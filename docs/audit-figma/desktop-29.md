# Audit Desain Figma — Halaman Absensi Santri (Guru) (`Desktop - 29`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 29** (`132:242`) · Tanggal audit: 2026-12-21 s.d. 2026-12-22.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `ping` dan `nodes(method: "get")`/`nodes(method: "get_batch")`. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Konvensi koordinat: **root-local** (0..1440 × 0..1024) memakai `x`/`y` FigCraft apa adanya; anak GROUP **tidak** menambah offset GROUP, anak FRAME menambah posisi frame induknya.
> Rujukan halaman: `Desktop - 29` adalah halaman peran **Guru** (lima entri sidebar; menu aktif **Absensi Guru**) berupa **halaman penuh baru**: tabel 6 baris + kartu info + chip status + tombol Lakukan Absensi + pagination. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **9 ms** pada ping terakhir; 4 ms pada Tahap 1). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**. Daftar frame mengacu pada `point.md` (Daftar 32 Frame Page 1); audit ini membaca hanya node target `132:242`.

| No | Nama Frame | Node ID | Ukuran | Status sebelum/setelah audit Desktop - 29 |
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
| 25 | Desktop - 29 | `132:242` | 1440×1024 | Diaudit di dokumen ini |
| 26 | Desktop - 30 | `137:714` | 1440×1024 | Belum diaudit |
| 27 | Desktop - 31 | `139:1055` | 1440×1024 | Belum diaudit |
| 28 | Desktop - 32 | `139:1297` | 1440×1024 | Belum diaudit |
| 29 | Desktop - 33 | `143:1259` | 1440×1024 | Belum diaudit |
| 30 | Desktop - 34 | `329:286` | 1440×1024 | Belum diaudit |
| 31 | Desktop - 35 | `329:441` | 1440×1024 | Belum diaudit |
| 32 | Desktop - 36 | `359:134` | 1440×1024 | Belum diaudit |

**Rekap Langkah 0:**
- Total frame top-level di Page 1: **32**, semuanya `1440×1024`.
- Sudah diaudit sebelum dokumen ini: **24**.
- Setelah audit Desktop - 29: progres **25 dari 32 frame**.
- Frame berikutnya sesuai urutan Page 1: **Desktop - 30 (`137:714`)**.
- **Desktop - 8, Desktop - 12, Desktop - 20, dan Desktop - 26 tidak ditemukan** di Page 1.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **9 ms** (terakhir; 4 ms pada Tahap 1) |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `132:242`, nama `Desktop - 29`, tipe `FRAME` |
| Posisi root di page | `x=11351`, `y=4615` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **45 node** (`#ffffff`, `visible:false` pada 43 FRAME + 2 INSTANCE; root `132:242` tidak termasuk karena fill-nya `#f9fafc`) |
| Jumlah child langsung | **21 node** (5 `TEXT` + 16 non-teks) |
| Total node unik | **197 node** = 1 root + 21 child langsung + **175 internal** |
| Kedalaman maksimum | Level **6** di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 21; depth 2 = 107; depth 3 = 46; depth 4 = 12; depth 5 = 7; depth 6 = 3 |
| Node gagal diperoleh | **0 node** — seluruh 197 node berhasil dibaca |

Distribusi tipe seluruh 197 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 45 | 1 | 9 | 35 |
| `VECTOR` | 66 | 0 | 0 | 66 |
| `TEXT` | 45 | 0 | 5 | 40 |
| `RECTANGLE` | 34 | 0 | 4 | 30 |
| `GROUP` | 5 | 0 | 2 | 3 |
| `INSTANCE` | 2 | 0 | 1 | 1 |
| **Total** | **197** | **1** | **21** | **175** |

- **0 node** `visible:false`; seluruh node visible true.
- Respons root terdegradasi ke `standard`; 22 node subtree ter-truncate diresolusi ulang.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 29` adalah halaman **Absensi Santri** untuk peran **Guru**. Frame top-level penuh `1440×1024` dengan sidebar, topbar, divider, kartu info pertemuan, chip status, tombol absensi, tabel 6 baris, dan pagination. Berdasarkan data:

- **Peran pengguna**: Guru — `Guru` / `wellyzahra@gmail.com` di topbar (`132:282`) dan sidebar (`143:1154`).
- **Lima entri sidebar**: `Dashboard` (`143:1163`), `Jadwal Mengajar` (`143:1169`), `Absensi Guru` (`143:1170`), `Kelola Nilai` (`143:1171`), `Logout` (`143:1172`). Menu aktif: **Absensi Guru** (highlight `143:1160`).
- **Kartu info**: `Mutawassit  A / Tafsir / 14.00 - 16.00 / Welly Zahra M, Kom / Pertemuan 8/16 / R1 (Dalam Masjid)` (`132:415`), chip `Sedang Berlangsung` (`132:440`), tombol `Lakukan Absensi` (`132:442`).
- **Tabel** (`132:288`): kolom `Pertemuan`, `Tanggal`, `Jam`, `Status`, `Aksi` (`132:323`-`132:327`), 6 baris (`6 Okt 2026`, `14.00 - 16.00`, status `Hadir` ×5 + `Tidak Hadir` ×1), pagination `1 2 ... 7`.
- **Tanpa modal, dropdown terbuka, empty/error/loading state, atau footer.** State UI statis default.
- **Bukan modal/state overlay**: seluruh 197 node dienumerasi; tidak ada scrim/backdrop/container dialog.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `132:242` memiliki **21 child langsung**: `Group 26` sidebar (`143:1148`), 5 elemen topbar (`132:277`, `132:282`, `132:283`, `132:285`, `132:278`), divider (`132:286`), `Frame 4` (`132:288`), 13 elemen kartu info + aksi (`132:413`, `132:415`, `132:416`, `132:418`, `132:424`, `132:431`, `132:432`, `132:434`, `132:440`, `132:441`, `132:442`, `132:443`, `140:1544`).
- **Tidak ada wrapper halaman**; posisi diatur manual. Sidebar berada dalam GROUP `Group 26` (`143:1148`, 380×1110 di `(-22,0)`).
- **45 node `TEXT`**: 5 child langsung root + 40 internal.
- **`Group 26` (`143:1148`)**: GROUP 380×1110; total **32 node termasuk dirinya** (18 child langsung + 13 descendant).
- **`Frame 4` (`132:288`)**: FRAME `(411,437)` 966×525; total **74 node termasuk dirinya** (74 child langsung pada respons, seluruh isi tabel).
- **2 INSTANCE**: `132:285` (49×48) dan `143:1150` (61×55), keduanya `qlementine-icons:user-16`.
- **5 GROUP**: `143:1148`, `132:434` (30×12), `132:279` (26.67×33.33), `132:419` (17.98×19.68), `132:444` (28×31.5).
- **52 node yang memiliki child** (dari 197 node).
- **45 hidden fill** `#ffffff` (43 FRAME + 2 INSTANCE).
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root | Internal | Total node |
|---|---:|---:|---:|
| Root frame | - | 0 | 1 |
| Sidebar `Group 26` | 1 | 31 | 32 |
| Topbar/header | 5 | 6 | 11 |
| Divider | 1 | 0 | 1 |
| Tabel `Frame 4` | 1 | 73 | 74 |
| Kartu info + aksi | 13 | 34 | 47 |
| **Total** | **21** | **175** | **197** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 29 (132:242, FRAME 1440×1024, clipsContent:true, 21 child langsung)
├─ Group 26 (143:1148, GROUP 380×1110 at -22,0; 18 child + 13 descendant):
│  143:1149 RECT bg sidebar; 143:1160 RECT highlight; 143:1151 FRAME logo (→1152);
│  143:1157 RECT image; 143:1150 INSTANCE user (+2); 143:1155 FRAME hamburger (→1156);
│  7 TEXT brand/akun/menu; 143:1164, 143:1173, 143:1175, 143:1178 FRAME ikon; 143:1181 VECTOR Absensi
├─ Topbar: 132:277 TEXT tanggal; 132:282 TEXT akun; 132:285 INSTANCE user (+2);
│  132:278 FRAME bell (→132:279 GROUP →2); 132:283 FRAME panah (→132:284 VECTOR)
├─ Divider: 132:286 RECT 1082×2
├─ Frame 4 (132:288, FRAME 966×525 at 411,437; 74 child):
│  132:289 kartu putih 963×525; 132:321/132:322 band header; 5 header;
│  6 baris (nomor, tanggal, jam, status, chip, eye/edit); 6 divider #e9edf0;
│  132:290-132:295 kotak pagination; 132:317/132:319 panah 18×36
└─ Kartu info + aksi: 132:413 latar 963×271; 132:415 teks; 132:416/132:418/132:424 ikon;
   132:431 chip + 132:432 titik + 132:440 status; 132:434 GROUP 30×12;
   132:441 tombol + 132:442 teks + 132:443 ikon; 140:1544 ikon
```

## 4. Inventaris Komponen Non-Teks (152 Node) (C)

> Seluruh **45 node `TEXT`** dirinci pada §5. Bagian ini memuat **152 node non-teks** = root 1 + 16 child langsung non-teks + 135 internal.

### 4.1 INSTANCE (2)

| Node ID | Nama komponen | Ukuran | Induk | Child |
|---|---|---|---|---|
| `132:285` | qlementine-icons:user-16 | 49×48 | `132:242` | 2 |
| `143:1150` | qlementine-icons:user-16 | 61×55 | `143:1148` | 2 |

### 4.2 FRAME (45 - termasuk root)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `132:242` | Desktop - 29 | 1440×1024 | - | 21 |
| `132:278` | akar-icons:bell | 40×40 | `132:242` | 1 |
| `132:283` | weui:arrow-outlined | 23×46 | `132:242` | 1 |
| `132:288` | Frame 4 | 966×525 | `132:242` | 74 |
| `132:297` | fe:edit | 34×34 | `132:288` | 1 |
| `132:300` | fe:edit | 34×34 | `132:288` | 2 |
| `132:302` | fe:edit | 34×34 | `132:300` | 2 |
| `132:309` | fe:edit | 34×34 | `132:288` | 2 |
| `132:311` | fe:edit | 34×34 | `132:309` | 2 |
| `132:317` | weui:arrow-outlined | 18×36 | `132:288` | 1 |
| `132:319` | weui:arrow-outlined | 18×36 | `132:288` | 1 |
| `132:368` | fe:edit | 34×34 | `132:288` | 1 |
| `132:370` | fe:edit | 34×34 | `132:288` | 1 |
| `132:373` | fe:edit | 34×34 | `132:288` | 2 |
| `132:375` | fe:edit | 34×34 | `132:373` | 2 |
| `132:385` | ant-design:eye-filled | 48×48 | `132:288` | 1 |
| `132:387` | ant-design:eye-filled | 48×48 | `132:288` | 2 |
| `132:389` | ant-design:eye-filled | 48×48 | `132:387` | 1 |
| `132:391` | ant-design:eye-filled | 48×48 | `132:288` | 2 |
| `132:393` | ant-design:eye-filled | 48×48 | `132:391` | 1 |
| `132:399` | ant-design:eye-filled | 48×48 | `132:288` | 3 |
| `132:401` | ant-design:eye-filled | 48×48 | `132:399` | 1 |
| `132:403` | ant-design:eye-filled | 48×48 | `132:399` | 2 |
| `132:407` | ant-design:eye-filled | 48×48 | `132:288` | 2 |
| `132:409` | ant-design:eye-filled | 48×48 | `132:407` | 1 |
| `132:411` | ant-design:eye-filled | 48×48 | `132:288` | 1 |
| `132:416` | eos-icons:storage-class | 24×24 | `132:242` | 1 |
| `132:418` | andrsrxn:calendar-days | 24×24 | `132:242` | 1 |
| `132:424` | icon-park-solid:people | 20×20 | `132:242` | 1 |
| `132:432` | icon-park-solid:round | 9×9 | `132:242` | 1 |
| `132:443` | iconmind:attendance-outline-regular | 42×42 | `132:242` | 1 |
| `140:1544` | fluent:conference-room-16-filled | 28×28 | `132:242` | 1 |
| `143:1151` | icon-park-solid:round | 69×69 | `143:1148` | 1 |
| `143:1155` | lucide:text-align-justify | 54×54 | `143:1148` | 1 |
| `143:1164` | boxicons:dashboard-alt-filled | 46×46 | `143:1148` | 4 |
| `143:1173` | fluent:calendar-agenda-clock-16-regular | 47×47 | `143:1148` | 1 |
| `143:1175` | carbon:report | 45×45 | `143:1148` | 2 |
| `143:1178` | basil:logout-solid | 37×37 | `143:1148` | 2 |
| `132:304` | fe:edit | 34×34 | `132:302` | 2 |
| `132:306` | fe:edit | 34×34 | `132:304` | 1 |
| `132:313` | fe:edit | 34×34 | `132:311` | 2 |
| `132:315` | fe:edit | 34×34 | `132:313` | 1 |
| `132:377` | fe:edit | 34×34 | `132:375` | 2 |
| `132:379` | fe:edit | 34×34 | `132:377` | 1 |
| `132:405` | ant-design:eye-filled | 48×48 | `132:403` | 1 |

**Tidak ada FRAME tanpa child** di frame ini.

### 4.3 GROUP (5)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `132:279` | Group | 26.67×33.33 | `132:278` | 2 |
| `132:419` | Group | 17.98×19.68 | `132:418` | 4 |
| `132:434` | Group | 30×12 | `132:242` | 5 |
| `132:444` | Group | 28×31.5 | `132:443` | 5 |
| `143:1148` | Group 26 | 380×1110 | `132:242` | 18 |

`132:434` berisi 5 VECTOR (`132:435`-`132:439`, stroke `#000000` w1.5) - ikon multi-orang.

### 4.4 Hidden fill #ffffff: 45 node (43 FRAME + 2 INSTANCE)

- FRAME (43): `132:278, 132:283, 132:297, 132:300, 132:302, 132:309, 132:311, 132:317, 132:319, 132:368, 132:370, 132:373, 132:375, 132:385, 132:387, 132:389, 132:391, 132:393, 132:399, 132:401, 132:403, 132:407, 132:409, 132:411, 132:416, 132:418, 132:424, 132:432, 132:443, 140:1544, 143:1151, 143:1155, 143:1164, 143:1173, 143:1175, 143:1178, 132:304, 132:306, 132:313, 132:315, 132:377, 132:379, 132:405`
- INSTANCE (2): `132:285, 143:1150`
- Root `132:242` tidak termasuk (fill `#f9fafc`).

### 4.5 Khusus `Frame 4` (132:288) - 74 anak langsung

Kartu putih `132:289` 963×525 (shadow) · **6 kotak pagination** `132:290`-`132:295` 35×33 · **15 FRAME `fe:edit`** 34×34 (sebagian bersarang) · **12 FRAME `ant-design:eye-filled`** 48×48 (bersarang) · **2 panah** `weui:arrow-outlined` **18×36** (`132:317`, `132:319`) · 5 header · 6 nomor · 6 tanggal · 6 jam · 6 status · 6 chip status (`#e6f8ec` ×5, `#fee2e2` ×1) · 6 divider `#e9edf0` · band header `#f1f7f5` (`132:321`, `132:322`) · latar ikon edit `#fef3c7` ×6.

### 4.6 Khusus kartu info + aksi - 13 child langsung

| Node | Nama | Tipe | Box | Fill/child |
|---|---|---|---|---|
| 132:413 | Rectangle 184 | RECTANGLE | (411,144); 963×271 | #ffffff, stroke #dce2e7 w1, shadow |
| 132:415 | Teks kartu info (7 baris, 132 karakter) | TEXT | (560,170); 435×184 | #182433 |
| 132:416 | eos-icons:storage-class | FRAME | (559,217); 24×24 | 1 child |
| 132:418 | andrsrxn:calendar-days | FRAME | (558,251); 24×24 | 1 child |
| 132:424 | icon-park-solid:people | FRAME | (563,285); 20×20 | 1 child |
| 132:431 | Rectangle 184 (chip) | RECTANGLE | (1148,174); 180×30 | #e4efff |
| 132:432 | icon-park-solid:round (titik) | FRAME | (1166,184); 9×9 | 1 child |
| 132:434 | Group (5 vector) | GROUP | (558,326); 30×12 | 5 child |
| 132:440 | Sedang Berlangsung | TEXT | (1190,180); 123×17 | #1d4ed8 |
| 132:441 | Rectangle 184 (tombol) | RECTANGLE | (1036,302); 306×59 | #0c6b53, stroke #0c6b53 w2, shadow #005c4b op1 |
| 132:442 | Lakukan Absensi | TEXT | (1125,316); 201×38 | #ffffff, Bold 20 |
| 132:443 | iconmind:attendance-outline-regular | FRAME | (1067,311); 42×42 | 1 child |
| 140:1544 | fluent:conference-room-16-filled | FRAME | (560,354); 28×28 | 1 child |

- **Posisi tombol:** teks `132:442` di `(1125,316)` vs Desktop - 22 `(1144,322)` → **19 px lebih kiri, 6 px lebih atas** (ukuran sama 201×38). Padding teks di latar `132:441`: kiri **89**, atas **14**, kanan **16**, bawah **7**; pusat teks dx **36.5**, dy **3.5**; ikon `132:443` padding kiri **31**.

### 4.7 Pagination - 6 kotak ADA

RECTANGLE `132:290`-`132:295` 35×33 di x **760/802/844/886/928/970**, y 909, fill #ffffff, stroke `#000000` w1, radius 2. Empat label (`132:384` `1`, `132:381` `2`, `132:383` `...`, `132:382` `7`) dipetakan ke kotak 2-5; kotak 1 dan 6 kosong.

## 5. Tipografi dan Seluruh Teks (45 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 45 teks

- **Font family**: Poppins untuk 44 teks - **SemiBold 34**, **Bold 6**, **Medium 4**; **1 teks tidak mengembalikan `fontName`** (`132:415`).
- **Font size**: 11 (1), 16 (24), 18 (4), 19 (5), 20 (1), 21 (5), 24 (1), 25 (1); **tidak dikembalikan (3)**: `132:282`, `132:415`, `143:1154`.
- **Line height**: `AUTO` untuk **44 teks**; **tidak tersedia (1)**: `132:415`.
- **Letter spacing**: `PERCENT 0` untuk **45 teks**.
- **Text auto resize**: `NONE` untuk **45 teks**.
- **Alignment**: `textAlign` **tidak dikembalikan untuk 45/45 teks**.
- **Fill teks**: `#182433` (25), `#ffffff` (8), `#0c6b53` (5), `#096147` (5), `#a51f23` (1), `#1d4ed8` (1).
- Bounding box adalah text box/line box metadata, **bukan** batas glyph aktual.
- Total karakter seluruh teks: **521**.

### 5.2 Seluruh teks (koordinat root-local)

**Sidebar (7 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 1 | `143:1153` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (81,200); 246×52 | 14 |
| 2 | `143:1154` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#ffffff` | (108,263); 218×79 | 25 |
| 3 | `143:1163` | `Dashboard` | SemiBold 21; `#ffffff` | (108,366); 246×52 | 9 |
| 4 | `143:1169` | `Jadwal Mengajar` | SemiBold 21; `#ffffff` | (110,442); 246×52 | 15 |
| 5 | `143:1170` | `Absensi Guru` | SemiBold 21; `#ffffff` | (112,511); 246×52 | 12 |
| 6 | `143:1171` | `Kelola Nilai` | SemiBold 21; `#ffffff` | (110,584); 246×52 | 12 |
| 7 | `143:1172` | `Logout` | SemiBold 21; `#ffffff` | (110,650); 246×52 | 6 |

**Topbar (2 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 8 | `132:277` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | 23 |
| 9 | `132:282` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#182433` | (1152,26); 218×79 | 25 |

**Kartu info dan aksi (3 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 10 | `132:415` | `Mutawassit  A\n         Tafsir\n         14.00 - 16.00\n         Welly Zahra M, Kom\n         Pertemuan 8/16\n         R1 (Dalam Masjid)\n` | font/size/lineHeight —; `#182433` | (560,170); 435×184 | 132 |
| 11 | `132:440` | `Sedang Berlangsung` | SemiBold 11; `#1d4ed8` | (1190,180); 123×17 | 18 |
| 12 | `132:442` | `Lakukan Absensi` | Bold 20; `#ffffff` | (1125,316); 201×38 | 15 |

**Tabel (33 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 13 | `132:323` | `Pertemuan` | Bold 19; `#0c6b53` | (430,465); 120×52 | 9 |
| 14 | `132:324` | `Tanggal` | Bold 19; `#0c6b53` | (589,465); 145×52 | 7 |
| 15 | `132:325` | `Jam` | Bold 19; `#0c6b53` | (824,463); 120×52 | 3 |
| 16 | `132:326` | `Status` | Bold 19; `#0c6b53` | (1028,463); 120×52 | 6 |
| 17 | `132:327` | `Aksi` | Bold 19; `#0c6b53` | (1254,463); 120×52 | 4 |
| 18 | `132:334` | `1` | SemiBold 16; `#182433` | (472,532); 24×34 | 1 |
| 19 | `132:335` | `2` | SemiBold 16; `#182433` | (471,602); 24×34 | 1 |
| 20 | `132:336` | `3` | SemiBold 16; `#182433` | (471,661); 24×34 | 1 |
| 21 | `132:337` | `4` | SemiBold 16; `#182433` | (471,729); 24×34 | 1 |
| 22 | `132:338` | `5` | SemiBold 16; `#182433` | (471,785); 24×34 | 1 |
| 23 | `132:339` | `6` | SemiBold 16; `#182433` | (471,851); 24×34 | 1 |
| 24 | `132:340` | `6 Okt 2026` | SemiBold 16; `#182433` | (588,535); 179×34 | 10 |
| 25 | `132:345` | `6 Okt 2026` | SemiBold 16; `#182433` | (588,603); 179×34 | 10 |
| 26 | `132:344` | `6 Okt 2026` | SemiBold 16; `#182433` | (589,663); 179×34 | 10 |
| 27 | `132:341` | `6 Okt 2026` | SemiBold 16; `#182433` | (588,721); 179×34 | 10 |
| 28 | `132:343` | `6 Okt 2026` | SemiBold 16; `#182433` | (588,785); 179×34 | 10 |
| 29 | `132:342` | `6 Okt 2026` | SemiBold 16; `#182433` | (588,854); 179×34 | 10 |
| 30 | `132:347` | `14.00 - 16.00` | SemiBold 16; `#182433` | (793,532); 290×34 | 13 |
| 31 | `132:457` | `14.00 - 16.00` | SemiBold 16; `#182433` | (793,594); 290×34 | 13 |
| 32 | `132:455` | `14.00 - 16.00` | SemiBold 16; `#182433` | (793,663); 290×34 | 13 |
| 33 | `132:461` | `14.00 - 16.00` | SemiBold 16; `#182433` | (793,724); 290×34 | 13 |
| 34 | `132:459` | `14.00 - 16.00` | SemiBold 16; `#182433` | (794,787); 290×34 | 13 |
| 35 | `132:463` | `14.00 - 16.00` | SemiBold 16; `#182433` | (794,851); 290×34 | 13 |
| 36 | `132:465` | `Hadir` | SemiBold 16; `#096147` | (1044,533); 122×16 | 5 |
| 37 | `133:114` | `Hadir` | SemiBold 16; `#096147` | (1048,599); 122×16 | 5 |
| 38 | `133:118` | `Hadir` | SemiBold 16; `#096147` | (1048,664); 122×16 | 5 |
| 39 | `133:128` | `Hadir` | SemiBold 16; `#096147` | (1048,727); 122×16 | 5 |
| 40 | `133:130` | `Hadir` | SemiBold 16; `#096147` | (1051,788); 122×16 | 5 |
| 41 | `133:132` | `Tidak Hadir` | SemiBold 16; `#a51f23` | (1023,850); 122×16 | 11 |
| 42 | `132:384` | `1` | Medium 18; `#182433` | (806,914); 28×23 | 1 |
| 43 | `132:381` | `2` | Medium 18; `#182433` | (848,914); 28×23 | 1 |
| 44 | `132:383` | `...` | Medium 18; `#182433` | (890,909); 28×23 | 3 |
| 45 | `132:382` | `7` | Medium 18; `#182433` | (930,913); 28×23 | 1 |

### 5.3 Ringkasan teks

| Font | Jumlah | Ukuran | Jumlah | Warna | Jumlah |
|---|---|---|---|---|---|
| Poppins SemiBold | 34 | 11 | 1 | #182433 | 25 |
| Poppins Bold | 6 | 16 | 24 | #ffffff | 8 |
| Poppins Medium | 4 | 18 | 4 | #0c6b53 | 5 |
| Tidak tersedia | 1 (132:415) | 19 | 5 | #096147 | 5 |
| | | 20 | 1 | #a51f23 | 1 |
| | | 21 | 5 | #1d4ed8 | 1 |
| | | 24 | 1 | | |
| | | 25 | 1 | | |
| | | Tidak tersedia | 3 | | |

### Verifikasi konsistensi

- 7 + 2 + 3 + 33 = **45 teks** = 45 node TEXT (5 langsung root + 40 internal).
- Total karakter = **521** = totalChars.
- 1 root + 21 child langsung + 175 internal = **197** = jumlah kolom Total distribusi tipe = jumlah seluruh bucket kedalaman (1+21+107+46+12+7+3).

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Total | Visible | Hidden |
|---|---:|---:|---:|
| `#ffffff` | 62 | 17 | 45 |
| `#182433` | 25 | 25 | 0 |
| `#0c6b53` | 9 | 9 | 0 |
| `#fbbc05` | 9 | 9 | 0 |
| `#000000` | 9 | 9 | 0 |
| `#fef3c7` | 6 | 6 | 0 |
| `#e9edf0` | 6 | 6 | 0 |
| `#e6f8ec` | 5 | 5 | 0 |
| `#096147` | 5 | 5 | 0 |
| `#f1f7f5` | 2 | 2 | 0 |
| `#1d4ed8` | 2 | 2 | 0 |
| `#f9fafc` | 1 | 1 | 0 |
| `#465362` | 1 | 1 | 0 |
| `#dce2e7` | 1 | 1 | 0 |
| `#fee2e2` | 1 | 1 | 0 |
| `#a51f23` | 1 | 1 | 0 |
| `#e4efff` | 1 | 1 | 0 |
| `#2dd4c0` | 1 | 1 | 0 |
| **Total SOLID** | **147** | | |
| IMAGE (`143:1157`) | **1** | 1 | 0 |
| **Total fill** | **148** | | |

- `#fbbc05` 9 fill adalah **vector pensil** di rantai `fe:edit` (`132:303, 305, 307, 312, 314, 316, 376, 378, 380`) - bukan teks.
- `#f1f7f5` 2 fill = band header `132:321` (963×77) + strip `132:322` (963×21) - dua bagian, overlap 963×21.

### 6.2 Stroke, radius, shadow, dan effects

- **Stroke (20 entri)**: `#000000` w1 `132:290`-`132:295`; `#fef3c7` w1 `132:296`, `132:299`, `132:308`, `132:366`, `132:367`, `132:372`; `#dce2e7` w1 `132:413`; `#000000` w2 `132:425`; `#000000` w1.5 `132:435`-`132:439`; `#0c6b53` w2 `132:441`.
- **Radius**: **197 node** = `0` (78) + `2` (6) + `5` (14) + `10` (2) + `15` (1) + `20` (1) + `25` (6) + `30` (1) + **tanpa atribut** (88).
- **Shadow**: `#61b55c80` r4 opacity 0.5 offset (0,4) pada `132:289` dan `132:413`; `#005c4b` r4 opacity **1** pada `132:441`.
- **Opacity non-1**: tidak ada (node maupun paint).
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | highlight `143:1160`, label `143:1170` - **gagal** |
| `#1d4ed8` / `#e4efff` | 5.77:1 | `Sedang Berlangsung` `132:440` di chip `132:431` |
| `#096147` / `#e6f8ec` | 6.76:1 | `Hadir` ×5 di chip `#e6f8ec` |
| `#a51f23` / `#fee2e2` | 6.10:1 | `Tidak Hadir` `133:132` di chip `133:126` |
| `#ffffff` / `#0c6b53` | 6.47:1 | `Lakukan Absensi` `132:442` di `132:441`; sidebar |
| `#182433` / `#ffffff` | 15.68:1 | teks kartu info `132:415` di `132:413`; label pagination |
| `#0c6b53` / `#f1f7f5` | 5.97:1 | header kolom `132:323` di band `132:321` |

### 6.4 Perbandingan palet status

| Status | Frame ini | Pembanding |
|---|---|---|
| Berlangsung | **#e4efff / #1d4ed8** (`132:431`/`132:440`) | Desktop - 22 dan Desktop - 28 - **sama**; Desktop - 19/21 #ecfff2/#0c6b53 atau #e6f8ec/#096147 |
| Hadir | **#e6f8ec / #096147** | Desktop - 24 Hadir - **sama**; admin #e6f8ec/#096147 - **sama** |
| Tidak Hadir | **#fee2e2 / #a51f23** | Desktop - 24 Alfa - **sama**; admin #fee2e2/#a51f23 - **sama** |

Kesimpulan: frame ini **mencampur tiga palet** dalam satu layar.

### Verifikasi konsistensi

- Fill: 18 warna = **147 solid** + 1 IMAGE = 148.
- Radius: 78+6+14+2+1+1+6+1+88 = **197** = jumlah node.
- INSTANCE 2, GROUP 5, FRAME 45 = distribusi tipe Tahap 1.
- Hidden fill 45 = 43 FRAME + 2 INSTANCE.
- Teks: 44 AUTO + 1 tidak tersedia = 45; 45 NONE.
- Stroke: 6+6+1+1+5+1 = 20.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

**Rumus konversi (satu kalimat):** root-local(n) = x/y FigCraft apa adanya + offset ancestor FRAME/INSTANCE saja (GROUP dilewati) - terbukti `Group 26` `143:1148` di `(-22,0)` sama dengan anak pertamanya `143:1149` di `(-22,0)`, dan anak `Frame 4` `132:288` di `(411,437)` memakai koordinat relatif frame itu; halaman = (11351 + x, 4615 + y).

### 7.1 Sidebar (`Group 26` 143:1148)
- Latar `143:1149`: `(-22,0)` 380×1110 → keluar root **kiri 22, bawah 86**.
- Highlight `143:1160`: `(-9,492)` 345×71 → keluar kiri **9**.
- Label aktif `143:1170`: `(112,511)` 246×52 → kanan **358** vs highlight **336** = overflow **22 px**; bawah 563 = 563 → **0**; pusat **dx 71.5, dy 9.5**.
- Pitch label: **76/69/73/66**.
- Ikon menu: 46×46 pusat x 57 · 47×47 (56.5) · 40×40 (61) · 45×45 (58.5) · 37×37 (57.5); dCy **-10/-14.5/-12/-9.5/-11.5**.

### 7.2 Logo
- Frame `143:1151`: `(137,120)` 69×69; image `143:1157`: `(123,115)` 98×63 → overlap **69×58**.
- Hamburger `143:1155`: `(20,46)` 54×54; vector `143:1156`: `(26.75,57.25)` 40.5×31.5.

### 7.3 Topbar
- Pusat y: user `132:285` 57 · bell `132:278` 58 · akun `132:282` 65.5 · tanggal `132:277` 66 · panah `132:283` 71 → rentang **14 px**.
- Panah `132:283`: `(1425,48)` 23×46 → kanan 1448, **keluar root 8 px**; vector `132:284`: melewati frame **9.0465/14.2983**, keluar root **17.046**.

### 7.4 Divider
- `132:286`: `(358,115)` 1082×2 → tepi kanan **1440** (tepat).

### 7.5 Tabel (`Frame 4` 132:288)
- Frame `(411,437)` 966×525; kartu `132:289` `(411,437)` 963×525 → frame **3 px lebih lebar** (kanan 1377 vs 1374), tinggi sama.
- Header band terbelah: `132:321` 963×77 + `132:322` 963×21 (overlap 963×21).
- 5 header: `Pertemuan` (430,465) · `Tanggal` (589,465) · `Jam` (824,463) · `Status` (1028,463) · `Aksi` (1254,463) - semua di dalam kartu.
- Nomor y `532/602/661/729/785/851` → pitch **70/59/68/56/66**.
- Kolom: nomor x 472/471×5; tanggal x 588/588/589/588/588/588; jam x 793×5/794; status x 1044/1048×3/1051/1023; aksi eye/edit.
- 6 divider `#e9edf0` `132:328`-`132:333`: x **416..1369** (953) - semua di dalam kartu dan root.
- Chip status vs teks: chip **memuat pusat teks**, tetapi teks keluar kanan chip **24/28/28/28/31 px** (Hadir) dan **3 px** (Tidak Hadir); Δ pusat **dx 35/39/39/39/42/14**, **dy -5.5/-3.5/-5.5/-5.5/-3.5/-5.5**.
- Rantai frame per baris 1-6: **eye 1/1/2/2/2/4** (`132:385`, `132:411`, `132:387`, `132:407`, `132:391`, `132:399`), **edit 1/1/1/4/4/4** (`132:368`, `132:370`, `132:297`, `132:300`, `132:309`, `132:373`); total frame per baris **2/2/3/6/6/8**.
- Pagination: 6 kotak 35×33 x `760/802/844/886/928/970` y 909; label `132:384`→kotak 2 (0.5, 0), `132:381`→kotak 3 (0.5, 0), `132:383`→kotak 4 (0.5, **-5**), `132:382`→kotak 5 (-1.5, -1); kotak 1 dan 6 kosong.
- Panah kiri `132:317`: `(785,944)` 18×36 → **18 px di bawah kartu**; vector `132:318` keluar **7.08/11.19**.
- Panah kanan `132:319`: `(980,908)` 18×36 → **overlap kotak 6 18×33**; vector `132:320` keluar **7.08/11.19**.

### 7.6 Kartu info + aksi
- Latar `132:413`: `(411,144)` 963×271 (stroke `#dce2e7` w1, shadow `#61b55c80`).
- Teks `132:415`: `(560,170)` 435×184 → margin **atas 26, kiri 149, kanan 379, bawah 61**.
- Ikon: `132:416` storage 24×24 · `132:418` kalender 24×24 · `132:424` people 20×20 (vector `132:425` VECTOR 15×15 di (565.5,287.5), stroke `#000000` w2) · `140:1544` conference 28×28 di (560,354).
- Chip `132:431`: `(1148,174)` 180×30; titik `132:432` (1166,184) 9×9; status `132:440` (1190,180) 123×17 → overflow **0/0**, pusat **dx 13.5, dy -0.5**.
- Grup `132:434`: `(558,326)` 30×12 (5 vector stroke `#000000` w1.5).
- Tombol `132:441`: `(1036,302)` 306×59, fill+stroke `#0c6b53` w2, shadow `#005c4b` opacity 1; teks `132:442`: `(1125,316)` 201×38 → padding **89/14/16/7**, pusat **dx 36.5, dy 3.5**; ikon `132:443`: `(1067,311)` 42×42 → padding kiri **31**.
- **Posisi tombol vs Desktop - 22**: 19 px lebih kiri, 6 px lebih atas.

### 7.7 Jarak dan batas root
- Divider → kartu info **27**; kartu info bawah 415 → tabel 437 **22**; tabel bawah 962 → root **62**.
- Margin kanan: frame **63**, kartu **66**, tombol **98**.
- Keluar root: sidebar kiri 22/bawah 86; highlight kiri 9; panah topbar kanan 8 (vector 17.046).

## 8. Temuan Terkonfirmasi dari Metadata (13 Temuan) (G)

Total temuan **Desktop - 29 = 13** (`T-01`–`T-13`; **P1 = 2, P2 = 4, P3 = 7**); padanan potensi visual di §9.1.

**Konfirmasi 11 pola sistemik:**

| Pola | Ada? | Node ID / angka | Prio |
|---|---|---|---|
| 1. Panah topbar ter-clip | **ADA** (T-02) | `132:283`/`132:284`; frame keluar root 8; vector 9.0465/14.2983, root 17.046 | P2 |
| 2. Highlight menu aktif 1.86:1 | **ADA** (T-01) | `143:1160`/`143:1170`; 1.86:1; kanan 22/bawah 0; dx 71.5/dy 9.5 | P1 |
| 3. Sidebar/highlight keluar root | **ADA** (T-04) | `143:1149` kiri 22/bawah 86; `143:1160` kiri 9 | P2 |
| 4. Ikon sidebar tidak seragam | **ADA** (T-06) | ukuran 37-47; pusat x 56.5-61; pitch 66-76; dCy 9.5-14.5 | P3 |
| 5. Hidden fill putih | **ADA** (T-07) | 45 node (43 FRAME + 2 INSTANCE) | P3 |
| 6. Logo image + frame overlap | **ADA** (T-08) | `143:1151`/`143:1157`; overlap **69×58** | P3 |
| 7. Topbar tidak sejajar vertikal | **ADA** (T-09) | pusat y 57-71, rentang 14 | P3 |
| 8. Vector panah melewati frame induk | **ADA** (T-03) | 23×46 `132:284`: 9.0465/14.2983; **18×36** `132:318`, `132:320`: **7.08/11.19** | P2 |
| 9. Divider tabel keluar kartu | **-** | 6 divider `132:328`-`132:333` x 416..1369 di dalam kartu 411..1374 dan root | - |
| 10. Pagination kotak duplikat/kosong | **ADA** (T-05) | 6 kotak `132:290`-`132:295`; 4 label; kotak 1 & 6 kosong; panah kanan overlap kotak 6 18×33; panah kiri 18 px di bawah kartu | P1 |
| 11. Palet status tidak konsisten | **ADA** (T-10) | Hadir `#e6f8ec`/`#096147`, Tidak Hadir `#fee2e2`/`#a51f23`, Berlangsung `#e4efff`/`#1d4ed8` - campuran tiga palet | P3 |

| ID | Prio | Temuan | Bukti Node ID dan angka |
|---|---|---|---|
| T-01 | **P1** | Highlight menu aktif 1.86:1; label melewati highlight 22 px. *(pola 2)* | `143:1160` #2dd4c0 345×71; `143:1170` putih 246×52; **1.86:1**; kanan **22**, bawah 0; dx 71.5/dy 9.5. |
| T-02 | **P2** | Panah topbar keluar root. *(pola 1)* | `132:283` kanan 1448 (**8**); `132:284` root 17.046; frame clips true. |
| T-03 | **P2** | Vector panah melewati frame induk. *(pola 8)* | 23×46 `132:284`: **9.0465/14.2983**; 18×36 `132:318`, `132:320`: **7.08/11.19**. |
| T-04 | **P2** | Sidebar/highlight keluar root. *(pola 3)* | `143:1149` 380×1110 di (-22,0) → kiri **22**, bawah **86**; `143:1160` kiri **9**; root clip true. |
| T-05 | **P1** | Pagination kotak kosong + panah menumpuk/keluar kartu. *(pola 10)* | 6 kotak vs 4 label; kotak 1 & 6 kosong; `132:383` dy -5; `132:382` dx -1.5/dy -1; `132:319` overlap kotak 6 **18×33**; `132:317` **18 px** di bawah kartu; vector 7.08/11.19. |
| T-06 | **P3** | Ikon/label sidebar tidak seragam. *(pola 4)* | 46/47/40/45/37; pusat x rentang 4.5; pitch 76/69/73/66; dCy 9.5-14.5. |
| T-07 | **P3** | 45 hidden fill #ffffff. *(pola 5)* | 43 FRAME + 2 INSTANCE (ID §4.4); root tidak termasuk. |
| T-08 | **P3** | Logo image dan frame beririsan. *(pola 6)* | overlap **69×58** (`143:1151` vs `143:1157`). |
| T-09 | **P3** | Topbar tidak sejajar vertikal. *(pola 7)* | pusat y 57/58/65.5/66/71; rentang **14**. |
| T-10 | **P3** | Palet status tidak konsisten antar frame. *(pola 11)* | Hadir `#e6f8ec`/`#096147` (sama Desktop - 24), Tidak Hadir `#fee2e2`/`#a51f23` (sama Desktop - 24/admin), Berlangsung `#e4efff`/`#1d4ed8` (sama Desktop - 22/28). |
| T-11 | **P3** | Shadow tombol pekat. *(baru)* | `132:441` DROP_SHADOW `#005c4b` opacity **1** r4 (0,4) - sama dengan Desktop - 22 `119:668`; beda dari `#61b55c80` opacity 0.5. |
| T-12 | **P3** | Rantai frame ikon aksi bersarang. *(baru)* | eye **1/1/2/2/2/4** lapis, edit **1/1/1/4/4/4** lapis per baris 1-6 (total frame per baris **2/2/3/6/6/8**); baris 5 = 2, bukan 4 seperti Desktop - 22. |
| T-13 | **P2** | Teks status melebar keluar chip. *(baru)* | Chip memuat pusat teks, tetapi teks keluar kanan chip **24/28/28/28/31 px** (Hadir) dan **3 px** (Tidak Hadir); Δ pusat dx **35/39/39/39/42/14**. |

**Rekap prioritas T: P1 = 2 (T-01, T-05); P2 = 4 (T-02, T-03, T-04, T-13); P3 = 7 (T-06-T-12). Total 13.**

### Verifikasi konsistensi
- Pola: 10 ADA + 1 "-" = 11.
- T: 2 + 4 + 7 = 13 = jumlah baris tabel T.
- Panah: 23×46 ×1 (132:283) dan 18×36 ×2 (132:317, 132:319); seluruh vector overflow.
- Rantai: eye 12 frame, edit 15 frame = 27 frame bersarang.

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (13 Potensi) (H)

> Seluruh butir adalah potensi dari metadata/geometri bounding box, **bukan** hasil inspeksi render.

| ID | T | Prio | Potensi masalah visual | Belum terverifikasi karena |
|---|---|---|---|---|
| V-01 | T-01 | **P1** | Label `Absensi Guru` pudar di highlight teal (1.86:1) dan keluar highlight 22 px kanan | Tidak ada render; overlap bbox bukan bukti glyph bertabrakan |
| V-02 | T-02 | **P2** | Panah topbar tampak terpotong: **frame** `132:283` berakhir 8 px di luar root | Clipping piksel belum diperiksa; butir ini hanya posisi frame terhadap root |
| V-03 | T-03 | **P2** | Ujung vector panah tampak ter-clip: `132:284` 9.0465/14.2983; `132:318`/`132:320` 7.08/11.19 (aspek vector terhadap frame - node sama dengan V-02 dan V-05, dinyatakan di sini sekali) | Clipping vector belum diperiksa |
| V-04 | T-04 | **P2** | Tepi kiri/bawah sidebar (22/86) dan kiri highlight (9) tampak terpotong | Hasil potongan butuh render |
| V-05 | T-05 | **P1** | Pagination tampak membingungkan: 6 kotak hanya 4 berlabel, kotak 1 & 6 kosong, `...` 5 px lebih tinggi, panah kanan menimpa kotak 6 (18×33), panah kiri menggantung 18 px di bawah kartu | Render belum diperiksa; maksud kotak kosong belum dikonfirmasi |
| V-06 | T-06 | **P3** | Ikon menu sidebar tampak tidak membentuk kolom seragam | Kesejajaran optis belum diperiksa |
| V-07 | T-07 | **P3** | 45 hidden fill putih berpotensi muncul sebagai kotak putih saat render atau ekspor; belum terverifikasi | Perilaku renderer terhadap fill `visible:false` belum diuji |
| V-08 | T-08 | **P3** | Logo tampak ganda/bergeser (overlap 69×58) | Isi IMAGE `143:1157` tidak tersedia; render belum diperiksa |
| V-09 | T-09 | **P3** | Item topbar tampak tidak sejajar vertikal (pusat y 57-71) | Persepsi optis butuh render |
| V-10 | T-10 | **P3** | Palet status tampak berbeda antar layar (campuran pola admin, Desktop - 24, dan Desktop - 22) | Perbandingan render lintas layar belum dilakukan |
| V-11 | T-11 | **P3** | Shadow tombol `#005c4b` opacity 1 tampak pekat dibanding shadow lain | Persepsi shadow butuh render |
| V-12 | T-12 | **P3** | Rantai frame ikon bersarang (eye 1/1/2/2/2/4, edit 1/1/1/4/4/4) berpotensi menumpuk ikon identik | Render belum diperiksa; maksud tumpukan tidak diketahui |
| V-13 | T-13 | **P2** | Teks status tampak melebar keluar chip 24-31 px (Hadir) / 3 px (Tidak Hadir) | Bbox teks = line box; chip memuat pusat teks tetapi bukan seluruh teks - butuh render |

**Rekap prioritas V: P1 = 2 (V-01, V-05); P2 = 4 (V-02, V-03, V-04, V-13); P3 = 7 (V-06-V-12). Total 13.**

### 9.2 Perlu Konfirmasi Konten (7 Butir: J.1–J.7) (J)

#### J.1 Hari vs tanggal
- Topbar `Kamis, 15 Oktober  2026` (`132:277`): 15 Okt 2026 = **Kamis** - konsisten.
- Kartu info `Mutawassit  A` (`132:415`) tidak memuat hari.
- Tabel: enam tanggal `6 Okt 2026` semua sama (`132:340`-`132:345`) - 6 Okt 2026 = **Selasa**.

#### J.2 Duplikat
- Enam tanggal sama `6 Okt 2026`; enam jam sama `14.00 - 16.00`; enam chip status (5 `Hadir`, 1 `Tidak Hadir`).
- Kartu `Pertemuan 8/16` (`132:415`) vs **6 baris** tabel vs pagination label `1 2 ... 7` (7 halaman menurut label).
- Enam kotak pagination vs 4 label (kotak 1 & 6 kosong).

#### J.3 Bentrok jadwal
- Kartu: `Mutawassit A / Tafsir / 14.00 - 16.00 / Welly Zahra M, Kom / Pertemuan 8/16 / R1 (Dalam Masjid)` - jam dan ruang ada di sini (bukan di tabel).
- Tabel: 6 baris semuanya `6 Okt 2026`, `14.00 - 16.00` - jika digabung dengan kartu, enam sesi bersamaan di jam dan ruang yang sama. Konfirmasi apakah bentrok.

#### J.4 Typo/karakter khusus
- `Mutawassit  A` - spasi ganda (`132:415`).
- Indentasi **9 spasi** dan **newline akhir** di `132:415` (132 karakter).
- `Kamis, 15 Oktober  2026` - spasi ganda (`132:277`).
- Pagination `...` - titik tiga literal (`132:383`).

#### J.5 Akun
- `Guru\nwellyzahra@gmail.com` di topbar `132:282` dan sidebar `143:1154` - **konsisten** (teks identik 25 karakter; warna #182433 vs #ffffff).
- Kartu menyebut `Welly Zahra M, Kom` (`132:415`) - apakah orang yang sama tidak dapat dipastikan dari teks.

#### J.6 State UI
- Chip: `Sedang Berlangsung` `#1d4ed8`/`#e4efff` (`132:440`/`132:431`), `Hadir` `#096147`/`#e6f8ec`, `Tidak Hadir` `#a51f23`/`#fee2e2` - tidak ada state lain di 45 teks.
- Tombol `Lakukan Absensi` (`132:441`): satu state statis - tidak ada node hover/disabled/pressed, tidak ada `visible:false`.
- 6 baris semua terisi - tidak ada state kosong di data.

#### J.7 Ruang kosong
- Sidebar kiri **22**, bawah **86**; highlight kiri **9**; panah topbar kanan **8**; tabel bawah 962 → root **62 px**; margin kanan frame **63**, kartu **66**, tombol **98**.

**Verifikasi konsistensi:** 13 T (P1=2, P2=4, P3=7) ↔ 13 V (P1=2, P2=4, P3=7) ↔ 7 butir J (`J.1`-`J.7`).

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

- **Node gagal: 0** dari **197 node** (1 root + 21 child langsung + 175 internal). Tidak ada timeout.
- **textAlign**: tidak dikembalikan untuk **45/45** teks: `132:277, 132:282, 132:323, 132:324, 132:325, 132:326, 132:327, 132:334, 132:335, 132:336, 132:337, 132:338, 132:339, 132:340, 132:345, 132:344, 132:341, 132:343, 132:342, 132:347, 132:457, 132:455, 132:461, 132:459, 132:463, 132:465, 133:114, 133:118, 133:128, 133:130, 133:132, 132:381, 132:382, 132:383, 132:384, 132:415, 132:440, 132:442, 143:1153, 143:1154, 143:1163, 143:1169, 143:1170, 143:1171, 143:1172`.
- **fontSize**: tidak tersedia untuk 3 node - `132:282`, `132:415`, `143:1154`.
- **fontName**: tidak tersedia untuk 1 node - `132:415`.
- **lineHeight**: AUTO 44 / tidak tersedia 1 (`132:415`); **textAutoResize**: NONE 45.
- **reactions/prototype**, **componentId** (2 INSTANCE: `132:285`, `143:1150`), dan **layoutMode/constraints** tidak dikembalikan.
- **Isi IMAGE** `143:1157`: fill hanya `{type, visible, opacity}`.
- **Konteks**: `132:425` VECTOR 15×15 di (565.5,287.5), induk `132:424`, stroke `#000000` w2; `#fbbc05` 9 fill adalah vector pensil di rantai `fe:edit` (bukan teks); `#f1f7f5` 2 fill adalah band header `132:321` (963×77) + strip `132:322` (963×21).
- **Butuh render**: clipping visual, tabrakan glyph, keterbacaan, urutan z, hasil shadow, perilaku hidden fill, isi image.

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **197 node** (1 root + 21 child langsung + 175 internal); **45 node `TEXT`** (521 karakter); **52 node berchild**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **13** (`T-01`–`T-13`; P1 = 2, P2 = 4, P3 = 7).
- **Potensi masalah visual belum diverifikasi**: **13** (`V-01`–`V-13`; P1 = 2, P2 = 4, P3 = 7).
- **Total temuan + potensi visual**: **26**.
- **Perlu konfirmasi konten**: **7 butir** (`J.1`–`J.7`).
- **Total butir audit**: **33** (13 temuan metadata + 13 potensi visual + 7 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 2 (`T-01`, `T-05`) | 2 (`V-01`, `V-05`) | 4 | Kontras menu aktif; pagination kosong/overlap. |
| **P2** | 4 (`T-02`, `T-03`, `T-04`, `T-13`) | 4 (`V-02`, `V-03`, `V-04`, `V-13`) | 8 | Panah topbar/vector, sidebar/highlight, teks status keluar chip. |
| **P3** | 7 (`T-06`–`T-12`) | 7 (`V-06`–`V-12`) | 14 | Ikon sidebar, hidden fill, logo, topbar, palet, shadow, rantai ikon. |
| **Total** | **13** | **13** | **26** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** - menu aktif `Absensi Guru` (`T-01`) dan pagination (`T-05`).
2. **Perbaiki kontras menu aktif (P1)** - teks `143:1170`/highlight `143:1160`; selaraskan label (kanan 22 px).
3. **Rapikan pagination (P1)** - isi/ kurangi kotak kosong 1 & 6; sejajarkan `132:383`/`132:382`; geser panah kiri masuk kartu; hindari panah kanan menimpa kotak 6.
4. **Rapikan P2** - panah topbar (`T-02`), vector overshoot (`T-03`), sidebar/highlight (`T-04`), chip vs teks status (`T-13`).
5. **Rapikan P3** - ikon sidebar (`T-06`), hidden fill (`T-07`), logo (`T-08`), topbar (`T-09`), palet (`T-10`), shadow (`T-11`), rantai ikon (`T-12`).
6. **Konfirmasi konten (J.1–J.7)** sebelum desain dijadikan acuan final.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** - seluruh **197 node** berhasil dibaca; identitas frame, fungsi halaman, hierarki, **45 teks**, warna, properti visual, geometri, dan kontras telah didokumentasikan. Total temuan metadata **13** (P1 = 2, P2 = 4, P3 = 7).
- **Audit visual: belum lengkap** - belum ada pemeriksaan screenshot/render; **13 potensi visual** tetap berstatus potensi.
- **Konten**: **7 butir** perlu konfirmasi (`J.1`–`J.7`).
- **Hubungan halaman**: `Desktop - 29` adalah halaman peran **Guru** (lima entri sidebar, aktif Absensi Guru) berisi Absensi Santri dengan tabel 6 baris; halaman penuh tersendiri, bukan modal/state overlay. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-29.md`.
