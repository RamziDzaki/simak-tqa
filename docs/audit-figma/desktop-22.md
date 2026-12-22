# Audit Desain Figma — Halaman Jadwal Mengajar Guru: Detail Pertemuan (`Desktop - 22`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 22** (`118:246`) · Tanggal audit: 2026-12-21 s.d. 2026-12-22.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `ping`, `get_channel`, `nodes(method: "get")`, dan `nodes(method: "get_batch")`; `get_current_page` tidak dipakai karena respons melebihi batas ukuran. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Konvensi koordinat: **root-local** (0..1440 × 0..1024) memakai `x`/`y` FigCraft apa adanya; anak GROUP **tidak** menambah offset GROUP, anak FRAME menambah posisi frame induknya.
> Rujukan halaman: `Desktop - 22` adalah halaman peran **Guru** (lima menu sidebar; menu aktif **Jadwal Mengajar**) berupa **halaman penuh baru tanpa judul halaman** (tidak ada teks heading H1; identitas dari kartu info dan tabel). Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **14 ms** pada ping terakhir; 3–7 ms pada pemeriksaan Tahap 1–4). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**. Daftar frame mengacu pada `point.md` (Daftar 32 Frame Page 1) karena enumerasi ulang `get_current_page` gagal: respons **430 KB** melebihi batas **49 KB**.

| No | Nama Frame | Node ID | Ukuran | Status sebelum/setelah audit Desktop - 22 |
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
| 19 | Desktop - 22 | `118:246` | 1440×1024 | Diaudit di dokumen ini |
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
- Sudah diaudit sebelum dokumen ini: **18**.
- Setelah audit Desktop - 22: progres **19 dari 32 frame**.
- Frame berikutnya sesuai urutan Page 1: **Desktop - 23 (`119:686`)**.
- **Desktop - 8, Desktop - 12, Desktop - 20, dan Desktop - 26 tidak ditemukan** di Page 1.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **14 ms** (terakhir; 3–7 ms pada pemeriksaan sebelumnya) |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `118:246`, nama `Desktop - 22`, tipe `FRAME` |
| Posisi root di page | `x=4976`, `y=4615` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **50 node** (`#ffffff`, `visible:false` pada 48 FRAME + 2 INSTANCE) |
| Jumlah child langsung | **23 node** (5 `TEXT` + 18 non-teks) |
| Total node unik | **209 node** = 1 root + 23 child langsung + **185 internal** |
| Kedalaman maksimum | Level **6** di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 23; depth 2 = 111; depth 3 = 49; depth 4 = 14; depth 5 = 8; depth 6 = 3 |
| Node gagal diperoleh | **0 node** — seluruh 209 node berhasil dibaca |

Distribusi tipe seluruh 209 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 50 | 1 | 10 | 39 |
| `VECTOR` | 71 | 0 | 1 | 70 |
| `TEXT` | 47 | 0 | 5 | 42 |
| `RECTANGLE` | 34 | 0 | 4 | 30 |
| `GROUP` | 5 | 0 | 2 | 3 |
| `INSTANCE` | 2 | 0 | 1 | 1 |
| **Total** | **209** | **1** | **23** | **185** |

- **0 node** `visible:false`; seluruh node visible true.
- **50 hidden fill** `#ffffff` (`visible:false` pada fill): 48 FRAME + 2 INSTANCE. ID lengkap ada di §4.4.
- Respons root terdegradasi otomatis ke `standard` karena 23 child langsung, dan 9 subtree ikon bersarang ter-truncate; seluruhnya dibaca ulang langsung per node (25 node tambahan) tanpa kegagalan.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 22` adalah halaman **Jadwal Mengajar** (detail satu pertemuan kelas) untuk peran **Guru**. Ini frame top-level penuh `1440×1024` dengan sidebar, topbar, divider, satu kartu info pertemuan, dan tabel sub-materi. Berdasarkan data:

- **Peran pengguna**: Guru — akun `Guru` / `wellyzahra@gmail.com` muncul di topbar (`118:286`) dan sidebar (`143:890`).
- **Lima entri sidebar**: `Dashboard` (`143:900`), `Jadwal Mengajar` (`143:906`), `Absensi Guru` (`143:907`), `Kelola Nilai` (`143:908`), `Logout` (`143:909`). Menu aktif: **Jadwal Mengajar**, ditandai highlight `143:895` `#2dd4c0` (345×71 di `(-9,421)`) yang bbox-nya mencakup label `143:906` (lihat §7).
- **Identitas halaman**: brand `TQA Darussalam` (`143:889`), tanggal topbar `Kamis, 15 Oktober  2026` (`118:281`). **Tidak ada judul halaman** (tidak ada teks heading besar selain brand dan header tabel).
- **Kartu info pertemuan** `118:500` (963×288, r30): teks `118:291` "Mutawassit  A / Tafsir / 14.00 - 16.00 / Welly Zahra M, Kom / Pertemuan 8/16 / Total Santri : 20 / R1 (Dalam Masjid)", badge ikon `118:543`, ikon pendukung `118:538`/`118:531`/`118:541`/`140:1469`, grup `118:569`, chip status `118:552` + `Sedang Berlangsung` (`116:80`), titik `118:554`, dan tombol `Lakukan Absensi` (`119:668`/`119:670`/`119:679`).
- **Tabel** `Frame 4` (`118:497`): kartu putih `118:292`, latar header `118:377`/`118:378`, kolom `Pertemuan`, `Tanggal`, `Sub Materi `, `Status`, `Aksi` (`118:379`–`118:384`), enam baris data (pertemuan 1–6), chip status + teks status, ikon aksi mata (`ant-design:eye-filled`) dan edit (`fe:edit`), serta pagination `1 2 ... 7` (`118:491`, `118:488`, `118:490`, `118:489` dengan 6 kotak `118:293`–`118:298` dan panah `118:371`/`118:373`).
- **Tanpa modal, dropdown terbuka, empty/error/loading state, atau footer.** State UI statis default.
- **Bukan modal/state overlay**: seluruh 209 node dienumerasi; tidak ada scrim/backdrop atau container dialog. Kontennya berbeda dari `Desktop - 21` (3 kartu kelas) — frame ini adalah halaman detail bertabel, sehingga ini **halaman baru** dengan shell sidebar/topbar yang sama, bukan state/modal dari frame lain.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `118:246` memiliki **23 child langsung**: 1 GROUP sidebar (`143:884`), 5 elemen topbar (`118:281`, `118:286`, `118:289`, `118:282`, `118:287`), 1 RECTANGLE divider (`118:290`), 15 elemen kartu info (`118:500`, `118:557`, `118:291`, `118:538`, `118:531`, `118:541`, `118:543`, `118:552`, `118:554`, `118:569`, `116:80`, `119:668`, `119:670`, `119:679`, `140:1469`), dan 1 FRAME tabel (`118:497`).
- **Tidak ada wrapper halaman**; struktur datar dan posisi diatur manual. Container utama adalah `Group 24` (`143:884`), `Frame 4` (`118:497`), dan `Frame 4` memuat 963×525 kartu tabel.
- **47 node `TEXT`**: 5 child langsung root + 42 internal.
- **`Group 24` (`143:884`)**: GROUP, root-local `(-22,0)`, 380×1110; total **32 node termasuk dirinya** (18 child langsung + 13 descendant). Direct child: 3 RECTANGLE, 8 FRAME, 7 TEXT, 1 INSTANCE, 1 VECTOR.
- **`Frame 4` (`118:497`)**: FRAME root-local `(411,437)`, 966×525; total **125 node termasuk dirinya** (76 child langsung + 124 descendant).
- **2 INSTANCE**: `118:289` (ikon user topbar, 49×48, 2 child) dan `143:886` (ikon user sidebar, 61×55, 2 child), keduanya `qlementine-icons:user-16`.
- **5 GROUP**: `118:283` (26.67×33.33, di bell `118:282`), `118:532` (17.98×19.68, di kalender `118:531`), `118:569` (30×12), `119:680` (28×31.5, di ikon absensi `119:679`), `143:884` (`Group 24`, 380×1110).
- **57 node yang memiliki child** (dari 209 node).
- **50 hidden fill** `#ffffff` (48 FRAME + 2 INSTANCE).
- **Rantai terdalam** (depth 6), contoh: `118:246 → 118:497 → 118:635 → 118:640 → 118:642 → …` (subtree ikon `ant-design:eye-filled` bersarang).
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root | Internal | Total node |
|---|---:|---:|---:|
| Root frame | - | 0 | 1 |
| Sidebar/nav termasuk `Group 24` | 1 | 31 | 32 |
| Topbar/header (tanggal, akun, user, bell, panah) | 5 | 6 | 11 |
| Divider | 1 | 0 | 1 |
| Kartu info header | 15 | 24 | 39 |
| Tabel (`Frame 4` + turunan) | 1 | 124 | 125 |
| **Total** | **23** | **185** | **209** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 22 (118:246, FRAME 1440×1024, clipsContent:true, 23 child langsung)
├─ Group 24 (143:884, GROUP 380×1110 at -22,0; 18 child + 13 descendant):
│  143:885 RECT bg sidebar; 143:895 RECT highlight; 143:887 FRAME logo (→143:888);
│  143:893 RECT image; 143:886 INSTANCE user (+2); 143:891 FRAME hamburger (→143:892);
│  7 TEXT brand/akun/menu; 143:901, 143:910, 143:912, 143:915 FRAME ikon; 143:918 VECTOR ikon Absensi
├─ Topbar: 118:281 TEXT tanggal; 118:286 TEXT akun; 118:289 INSTANCE user (+2);
│  118:282 FRAME bell (→118:283 GROUP →2); 118:287 FRAME panah (→118:288 VECTOR)
├─ Divider: 118:290 RECT 1082×2
├─ Kartu info header: 118:500 RECT kartu; 118:557 VECTOR; 118:291 TEXT detail;
│  118:538 / 118:531 / 118:541 / 140:1469 FRAME ikon; 118:543 FRAME badge (→118:547, 118:544);
│  118:552 RECT chip + 118:554 FRAME titik + 116:80 TEXT status; 118:569 GROUP 30×12;
│  119:668 RECT tombol + 119:670 TEXT + 119:679 FRAME ikon (→119:680 GROUP)
└─ Frame 4 (118:497, FRAME 966×525 at 411,437; 76 child):
   118:292 kartu putih 963×525; 118:377/118:378 latar header; 5 TEXT header;
   6 divider 118:385–118:390; 6 baris data (nomor, tanggal, sub materi, status, chip, ikon aksi);
   118:293–118:298 kotak pagination; 118:371/118:373 panah (→vector)
```

## 4. Inventaris Komponen Non-Teks (162 Node) (C)

> Seluruh **47 node `TEXT`** dirinci pada §5. Bagian ini memuat **162 node non-teks** = root 1 + 18 child langsung non-teks + 143 internal. Semua koordinat root-local.

### 4.1 INSTANCE (2)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `118:289` | qlementine-icons:user-16 | 49×48 | `118:246` | 2 |
| `143:886` | qlementine-icons:user-16 | 61×55 | `143:884` | 2 |

### 4.2 FRAME (50 — termasuk root dan `Frame 4`)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `118:246` | Desktop - 22 | 1440×1024 | - | 23 |
| `118:282` | akar-icons:bell | 40×40 | `118:246` | 1 |
| `118:287` | weui:arrow-outlined | 23×46 | `118:246` | 1 |
| `118:497` | Frame 4 | 966×525 | `118:246` | 76 |
| `118:321` | fe:edit | 34×34 | `118:497` | 1 |
| `118:324` | fe:edit | 34×34 | `118:497` | 2 |
| `118:326` | fe:edit | 34×34 | `118:324` | 2 |
| `118:333` | fe:edit | 34×34 | `118:497` | 2 |
| `118:335` | fe:edit | 34×34 | `118:333` | 2 |
| `118:371` | weui:arrow-outlined | 18×36 | `118:497` | 1 |
| `118:373` | weui:arrow-outlined | 18×36 | `118:497` | 1 |
| `118:462` | fe:edit | 34×34 | `118:497` | 1 |
| `118:464` | fe:edit | 34×34 | `118:497` | 1 |
| `118:480` | fe:edit | 34×34 | `118:497` | 2 |
| `118:482` | fe:edit | 34×34 | `118:480` | 2 |
| `118:624` | ant-design:eye-filled | 48×48 | `118:497` | 1 |
| `118:626` | ant-design:eye-filled | 48×48 | `118:497` | 2 |
| `118:629` | ant-design:eye-filled | 48×48 | `118:626` | 1 |
| `118:635` | ant-design:eye-filled | 48×48 | `118:497` | 3 |
| `118:637` | ant-design:eye-filled | 48×48 | `118:635` | 1 |
| `118:640` | ant-design:eye-filled | 48×48 | `118:635` | 2 |
| `118:650` | ant-design:eye-filled | 48×48 | `118:497` | 3 |
| `118:652` | ant-design:eye-filled | 48×48 | `118:650` | 1 |
| `118:654` | ant-design:eye-filled | 48×48 | `118:650` | 2 |
| `118:645` | ant-design:eye-filled | 48×48 | `118:497` | 2 |
| `118:647` | ant-design:eye-filled | 48×48 | `118:645` | 1 |
| `118:632` | ant-design:eye-filled | 48×48 | `118:497` | 1 |
| `118:538` | eos-icons:storage-class | 24×24 | `118:246` | 1 |
| `118:531` | andrsrxn:calendar-days | 24×24 | `118:246` | 1 |
| `118:541` | icon-park-solid:people | 20×20 | `118:246` | 1 |
| `118:543` | icon-park-solid:round | 99×99 | `118:246` | 2 |
| `118:547` | icon-park-solid:round | 99×99 | `118:543` | 1 |
| `118:544` | akar-icons:arrow-right | 48×48 | `118:543` | 1 |
| `118:554` | icon-park-solid:round | 9×9 | `118:246` | 1 |
| `119:679` | iconmind:attendance-outline-regular | 42×42 | `118:246` | 1 |
| `140:1469` | fluent:conference-room-16-filled | 29×29 | `118:246` | 1 |
| `143:887` | icon-park-solid:round | 69×69 | `143:884` | 1 |
| `143:891` | lucide:text-align-justify | 54×54 | `143:884` | 1 |
| `143:901` | boxicons:dashboard-alt-filled | 46×46 | `143:884` | 4 |
| `143:910` | fluent:calendar-agenda-clock-16-regular | 47×47 | `143:884` | 1 |
| `143:912` | carbon:report | 45×45 | `143:884` | 2 |
| `143:915` | basil:logout-solid | 37×37 | `143:884` | 2 |
| `118:328` | fe:edit | 34×34 | `118:326` | 2 |
| `118:330` | fe:edit | 34×34 | `118:328` | 1 |
| `118:337` | fe:edit | 34×34 | `118:335` | 2 |
| `118:339` | fe:edit | 34×34 | `118:337` | 1 |
| `118:484` | fe:edit | 34×34 | `118:482` | 2 |
| `118:486` | fe:edit | 34×34 | `118:484` | 1 |
| `118:642` | ant-design:eye-filled | 48×48 | `118:640` | 1 |
| `118:656` | ant-design:eye-filled | 48×48 | `118:654` | 1 |

### 4.3 GROUP (5)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `118:283` | Group | 26.67×33.33 | `118:282` | 2 |
| `118:532` | Group | 17.98×19.68 | `118:531` | 4 |
| `118:569` | Group | 30×12 | `118:246` | 5 |
| `119:680` | Group | 28×31.5 | `119:679` | 5 |
| `143:884` | Group 24 | 380×1110 | `118:246` | 18 |

### 4.4 Hidden fill #ffffff: 50 node (48 FRAME + 2 INSTANCE)

- FRAME (48): `118:282`, `118:287`, `118:321`, `118:324`, `118:326`, `118:333`, `118:335`, `118:371`, `118:373`, `118:462`, `118:464`, `118:480`, `118:482`, `118:624`, `118:626`, `118:629`, `118:635`, `118:637`, `118:640`, `118:650`, `118:652`, `118:654`, `118:645`, `118:647`, `118:632`, `118:538`, `118:531`, `118:541`, `118:543`, `118:547`, `118:544`, `118:554`, `119:679`, `140:1469`, `143:887`, `143:891`, `143:901`, `143:910`, `143:912`, `143:915`, `118:328`, `118:330`, `118:337`, `118:339`, `118:484`, `118:486`, `118:642`, `118:656`
- INSTANCE (2): `118:289`, `143:886`

## 5. Tipografi dan Seluruh Teks (47 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 47 teks

- **Font family**: **Poppins** pada 46 teks (SemiBold 36, Bold 6, Medium 4); **1 teks tidak mengembalikan `fontName`** (`118:291`).
- **Font size**: 11 (7), 16 (20), 18 (4), 19 (5), 20 (1), 21 (5), 24 (1), 25 (1); **tidak dikembalikan (3)**: `118:286`, `118:291`, `143:890`.
- **Line height**: `AUTO` untuk **46 teks**; **tidak tersedia (1)**: `118:291`; `PIXELS` **0**.
- **Letter spacing**: `PERCENT 0` untuk **47 teks**.
- **Text auto resize**: `NONE` untuk **46 teks**; `HEIGHT` untuk **1 teks** (`118:291`).
- **Alignment**: `textAlign` **tidak dikembalikan untuk seluruh 47 teks**.
- **Fill teks**: `#182433` (27), `#ffffff` (8), `#0c6b53` (5), `#1d4ed8` (5), `#465362` (1), `#fbbc05` (1); seluruh teks visible, opacity 1.
- Bounding box adalah text box/line box metadata, **bukan** batas glyph aktual.
- Total karakter seluruh teks: **835**.

### 5.2 Seluruh teks (koordinat root-local)

**Sidebar (7 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 1 | `143:889` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (74,215); 246×52 | 14 |
| 2 | `143:890` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#ffffff` | (112,266); 218×79 | 25 |
| 3 | `143:900` | `Dashboard` | SemiBold 21; `#ffffff` | (108,366); 246×52 | 9 |
| 4 | `143:906` | `Jadwal Mengajar` | SemiBold 21; `#ffffff` | (110,442); 246×52 | 15 |
| 5 | `143:907` | `Absensi Guru` | SemiBold 21; `#ffffff` | (112,511); 246×52 | 12 |
| 6 | `143:908` | `Kelola Nilai` | SemiBold 21; `#ffffff` | (110,584); 246×52 | 12 |
| 7 | `143:909` | `Logout` | SemiBold 21; `#ffffff` | (110,650); 246×52 | 6 |

**Topbar (2 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 8 | `118:281` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | 23 |
| 9 | `118:286` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#182433` | (1152,26); 218×79 | 25 |

**Kartu info header (3 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 10 | `118:291` | `Mutawassit  A`<br>`         Tafsir`<br>`         14.00 - 16.00`<br>`         Welly Zahra M, Kom`<br>`         Pertemuan 8/16`<br>`         Total Santri : 20`<br>`         R1 (Dalam Masjid)` | font/size/lineHeight —; `#182433` | (561,147); 435×252 | 158 |
| 11 | `116:80` | `Sedang Berlangsung` | SemiBold 11; `#1d4ed8` | (1190,156); 123×17 | 18 |
| 12 | `119:670` | `Lakukan Absensi` | Bold 20; `#ffffff` | (1144,322); 201×38 | 15 |

**Header tabel (5 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 13 | `118:379` | `Pertemuan` | Bold 19; `#0c6b53` | (430,465); 120×52 | 9 |
| 14 | `118:380` | `Tanggal` | Bold 19; `#0c6b53` | (589,465); 145×52 | 7 |
| 15 | `118:381` | `Sub Materi ` (spasi akhir) | Bold 19; `#0c6b53` | (816,462); 120×52 | 11 |
| 16 | `118:382` | `Status` | Bold 19; `#0c6b53` | (1116,465); 120×52 | 6 |
| 17 | `118:384` | `Aksi` | Bold 19; `#0c6b53` | (1275,465); 120×52 | 4 |

**Isi tabel (26 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 18 | `118:391` | `1` | SemiBold 16; `#182433` | (472,532); 24×34 | 1 |
| 19 | `118:392` | `2` | SemiBold 16; `#182433` | (471,602); 24×34 | 1 |
| 20 | `118:393` | `3` | SemiBold 16; `#182433` | (471,661); 24×34 | 1 |
| 21 | `118:394` | `4` | SemiBold 16; `#182433` | (471,729); 24×34 | 1 |
| 22 | `118:395` | `5` | SemiBold 16; `#182433` | (471,785); 24×34 | 1 |
| 23 | `118:396` | `6` | SemiBold 16; `#182433` | (471,851); 24×34 | 1 |
| 24 | `118:397` | `6 Okt 2026` | SemiBold 16; `#182433` | (588,535); 179×34 | 10 |
| 25 | `118:580` | `6 Okt 2026` | SemiBold 16; `#182433` | (588,603); 179×34 | 10 |
| 26 | `118:578` | `6 Okt 2026` | SemiBold 16; `#182433` | (589,663); 179×34 | 10 |
| 27 | `118:584` | `6 Okt 2026` | SemiBold 16; `#182433` | (588,785); 179×34 | 10 |
| 28 | `118:576` | `6 Okt 2026` | SemiBold 16; `#182433` | (588,721); 179×34 | 10 |
| 29 | `118:582` | `6 Okt 2026` | SemiBold 16; `#182433` | (588,854); 179×34 | 10 |
| 30 | `118:403` | `Menentukan tanda baris pada huruf hijaiyah.` | SemiBold 16; `#182433` | (754,525); 290×34 | 43 |
| 31 | `118:610` | `Menentukan tanda baris pada huruf hijaiyah.` | SemiBold 16; `#182433` | (754,525); 290×34 | 43 |
| 32 | `118:612` | `Menentukan tanda baris pada huruf hijaiyah.` | SemiBold 16; `#182433` | (754,525); 290×34 | 43 |
| 33 | `118:620` | `Menentukan tanda baris pada huruf hijaiyah.` | SemiBold 16; `#182433` | (757,588); 290×34 | 43 |
| 34 | `118:614` | `Menentukan tanda baris pada huruf hijaiyah.` | SemiBold 16; `#182433` | (757,715); 290×34 | 43 |
| 35 | `118:616` | `Menentukan tanda baris pada huruf hijaiyah.` | SemiBold 16; `#182433` | (757,776); 290×34 | 43 |
| 36 | `118:618` | `Menentukan tanda baris pada huruf hijaiyah.` | SemiBold 16; `#182433` | (759,841); 290×34 | 43 |
| 37 | `118:608` | `-` | SemiBold 16; `#182433` | (857,669); 141×34 | 1 |
| 38 | `118:416` | `Sedang Berlangsung` | SemiBold 11; `#1d4ed8` | (1099,536); 122×16 | 18 |
| 39 | `118:598` | `Sedang Berlangsung` | SemiBold 11; `#1d4ed8` | (1099,729); 122×16 | 18 |
| 40 | `118:602` | `Sedang Berlangsung` | SemiBold 11; `#1d4ed8` | (1099,793); 122×16 | 18 |
| 41 | `118:606` | `Sedang Berlangsung` | SemiBold 11; `#1d4ed8` | (1099,856); 122×16 | 18 |
| 42 | `118:590` | `Selesai` | SemiBold 11; `#465362` | (1135,603); 122×16 | 7 |
| 43 | `118:594` | `Belum Dimulai` | SemiBold 11; `#fbbc05` | (1114,667); 122×16 | 13 |

**Pagination (4 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 44 | `118:491` | `1` | Medium 18; `#182433` | (806,914); 28×23 | 1 |
| 45 | `118:488` | `2` | Medium 18; `#182433` | (848,914); 28×23 | 1 |
| 46 | `118:490` | `...` | Medium 18; `#182433` | (890,909); 28×23 | 3 |
| 47 | `118:489` | `7` | Medium 18; `#182433` | (930,913); 28×23 | 1 |

### 5.3 Catatan tipografi dan copy (fakta metadata)

- Font: Poppins SemiBold (36), Poppins Bold (6: 5 header tabel + tombol), Poppins Medium (4: pagination), tidak tersedia (1: `118:291`).
- Tiga teks tanpa `fontSize`: `118:286`, `118:291`, `143:890`; satu teks tanpa `fontName`/`lineHeight`: `118:291`.
- `textAutoResize: HEIGHT` hanya pada `118:291`; 46 lainnya `NONE`.
- **Teks bertumpuk identik**: `118:403`, `118:610`, `118:612` di `(754,525)` 290×34, sibling index **40/41/42** di `118:497` (urutan layer dari bawah ke atas: `118:403` → `118:610` → `118:612`). Deteksi atas 47 teks tidak menemukan tumpukan identik lain. Baris 3 adalah `-` `118:608` di `(857,669)`, bukan tumpukan.
- Anomali copy: `Mutawassit  A` (spasi ganda) dan indentasi 9 spasi pada `118:291`; `Sub Materi ` (spasi akhir) pada `118:381`; tanggal dua spasi pada `118:281`.
- Karena seluruh `textAlign` tidak dikembalikan, kecukupan ruang dan posisi glyph aktual belum dapat dipastikan tanpa render.

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Jumlah entri fill | Visible | Hidden | Penggunaan utama |
|---|---:|---:|---:|---|
| `#ffffff` | 67 | 17 | 50 | kartu, kotak pagination, teks putih, wrapper ikon hidden |
| `#182433` | 27 | 27 | 0 | teks utama |
| `#000000` | 12 | 12 | 0 | vector ikon (storage, people, group) |
| `#fbbc05` | 10 | 10 | 0 | teks `Belum Dimulai`, vector ikon mata |
| `#0c6b53` | 9 | 9 | 0 | sidebar, header tabel, tombol, ikon |
| `#fef3c7` | 7 | 7 | 0 | chip `Belum Dimulai`, latar ikon edit |
| `#e9edf0` | 6 | 6 | 0 | 6 divider tabel |
| `#1d4ed8` | 6 | 6 | 0 | 5 teks status + titik 118:555 |
| `#e4efff` | 5 | 5 | 0 | chip status biru (118:409, 118:596, 118:600, 118:604, 118:552) |
| `#465362` | 2 | 2 | 0 | vector panah 118:288, teks `Selesai` |
| `#f1f7f5` | 2 | 2 | 0 | latar header tabel 118:377, 118:378 |
| `#f9fafc` | 1 | 1 | 0 | background root |
| `#dce2e7` | 1 | 1 | 0 | divider 118:290 |
| `#eef1f4` | 1 | 1 | 0 | chip `Selesai` 118:588 |
| `#2dd4c0` | 1 | 1 | 0 | highlight menu aktif 143:895 |
| `IMAGE` | 1 | 1 | 0 | `143:893` (logo image); isi tidak tersedia |
| **Total** | **158** | | | **157 fill solid + 1 IMAGE** |

Catatan:
- **50 hidden fill** seluruhnya `#ffffff`; ini status properti fill, bukan node `visible:false`.
- Tidak ada node `visible:false`.
- `#2dd4c0` adalah bagian palet utama (highlight menu aktif), bukan warna di luar palet.
- Warna di luar palet utama yang tetap perlu ditandai: `#1d4ed8`/`#e4efff` (Berlangsung), `#fbbc05`/`#fef3c7` (Belum Dimulai), `#e9edf0`, `#f1f7f5`, `#000000`, shadow `#61b55c80` dan `#005c4b`.

### 6.2 Stroke, radius, shadow, dan effects

- **Stroke (20 entri)**: `#000000` w1 pada `118:293`–`118:298`; `#fef3c7` w1 pada `118:320`, `118:323`, `118:332`, `118:458`, `118:459`, `118:479`; `#dce2e7` w1 pada `118:500`; `#000000` w2 pada `118:542`; `#000000` w1.5 pada `118:570`–`118:574`; `#0c6b53` w2 pada `119:668`.
- **Radius**: **209 node** = `0` (85) + `2` (6: kotak pagination) + `5` (14) + `10` (2) + `15` (1: tombol) + `20` (1) + `25` (6: chip status + chip header) + `30` (1: kartu info) + `60` (1: badge) + **tanpa atribut** (92: 47 TEXT + 5 GROUP + 40 lainnya). Tidak ada `rectangleCornerRadii`.
- **Shadow**: `DROP_SHADOW` radius `4`, warna `#61b55c80`, opacity `0.5`, offset `(0,4)` pada **2 node**: `118:292`, `118:500`; plus `DROP_SHADOW` radius `4`, warna `#005c4b`, opacity `1`, offset `(0,4)` pada **1 node**: `119:668`.
- **Opacity non-1**: **0 node**; opacity paint juga seluruhnya 1.
- **Effects lain**: tidak ada `BACKGROUND_BLUR`.
- Tidak ada `layoutMode`/Auto Layout, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

Kontras dihitung dari HEX metadata, **bukan** hasil pengamatan render. Ambang: AA normal 4.5:1; AA large 3:1; AAA normal 7:1.

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | teks menu aktif `143:906` di highlight `143:895` — **GAGAL** 3:1/4.5:1 |
| `#fbbc05` / `#fef3c7` | **1.53:1** | teks `Belum Dimulai` `118:594` di chip `118:592` — **GAGAL AA** untuk 11px SemiBold (teks normal, bukan teks besar WCAG) |
| `#1d4ed8` / `#e4efff` | 5.77:1 | `116:80` di `118:552`; `118:416` di `118:409`; `118:598` di `118:596`; `118:602` di `118:600`; `118:606` di `118:604` |
| `#465362` / `#eef1f4` | 6.93:1 | `Selesai` `118:590` di chip `118:588` |
| `#ffffff` / `#0c6b53` | 6.47:1 | teks sidebar di `143:885`; tombol `Lakukan Absensi` `119:670` di `119:668` |
| `#0c6b53` / `#f1f7f5` | 5.97:1 | header tabel `118:379`–`118:384` di latar `118:377` |
| `#182433` / `#ffffff` | 15.68:1 | teks tabel di kartu putih `118:292` |

Dua pasangan yang gagal: highlight menu aktif (P1) dan teks `Belum Dimulai` (P2).

**Perbandingan palet status dengan audit sebelumnya** (dari ringkasan audit, bukan pembacaan file):

| Status | Frame ini | Pembanding |
|---|---|---|
| Berlangsung | **#e4efff / #1d4ed8** (`118:409`/`118:416`, `118:596`/`598`, `118:600`/`602`, `118:604`/`606`, `118:552`/`116:80`) | admin #e6f8ec/#096147; Desktop - 19 #ecfff2/#0c6b53; Desktop - 21 #e6f8ec/#096147 — **tidak sama dengan satu pun** |
| Belum Dimulai | **#fef3c7 / #fbbc05** (`118:592`/`118:594`) | Desktop - 2 chip "Akan Datang" #fef3c7/#fbbc05 — **sama**; Desktop - 19/21 "Belum" #fee2e2/#ea4335 — berbeda |
| Selesai | **#eef1f4 / #465362** (`118:588`/`118:590`) | Desktop - 2 dan Desktop - 19 #eef1f4/#465362 — **sama** |
| Tombol | #ffffff / #0c6b53 (`119:670`/`119:668`) | Desktop - 15 "Ya" #1d4ed7 — **selisih 1 digit hex** dari #1d4ed8 di sini; "Tidak" #facc16 — berbeda dari #fbbc05 |
| Tidak dipakai | - | #a51f23, #ea4335, #096147, #ecfff2, #e6f8ec tidak muncul di frame ini |

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

**Konvensi dan rumus (sekali):**

> **`root-local(n) = (x, y)` dikembalikan FigCraft apa adanya + offset ancestor berjenis FRAME/INSTANCE saja; ancestor GROUP tidak menambah offset.**
> **`halaman = (4976 + x, 4615 + y)`.**

Pada frame ini satu-satunya container FRAME di jalur teks adalah `Frame 4` `118:497` di `(411,437)`; `Group 24` `143:884` adalah GROUP sehingga dilewati.

### 7.1 Anchor utama

| Elemen | Bounds root-local |
|---|---|
| Root | `0..1440 × 0..1024` |
| Sidebar `143:885` | `-22..358 × 0..1110` |
| Highlight `143:895` | `-9..336 × 421..492` |
| Label aktif `143:906` | `110..356 × 442..494` |
| Garis `118:290` | `358..1440 × 115..117` |
| Frame logo `143:887` | `122..191 × 142..211` |
| Image logo `143:893` | `108..206 × 135..198` |
| Hamburger `143:891` | `20..74 × 46..100` |
| Tanggal `118:281` | `393..690 × 47..85` |
| Akun `118:286` | `1152..1370 × 26..105` |
| User topbar `118:289` | `1084..1133 × 33..81` |
| Bell `118:282` | `1010..1050 × 38..78` |
| Frame panah `118:287` | `1425..1448 × 48..94` |
| Vector panah `118:288` | `1443.37..1457.05 × 83.44..108.30` |
| Kartu info `118:500` | `411..1374 × 134..422` |
| Badge `118:543` | `434..533 × 223..322` |
| Tombol `119:668` | `1084..1345 × 307..366` |
| `Frame 4` `118:497` | `411..1377 × 437..962` |
| Kartu tabel `118:292` | `411..1374 × 437..962` |
| Latar header `118:377` | `411..1374 × 437..514` |
| Divider `118:385`–`118:390` | `416..1369 × 578..893` |
| Kotak pagination `118:293`–`118:298` | `760..1005 × 909..942` |
| Panah kiri `118:371` | `785..803 × 944..980` |
| Panah kanan `118:373` | `980..998 × 908..944` |

### 7.2 Sidebar dan topbar

- **Sidebar**: `143:885` keluar root kiri **22 px**, atas **0 px**, bawah **86 px**. Highlight `143:895` keluar kiri **9 px**.
- **Label aktif `Jadwal Mengajar`**: melewati kanan highlight **20 px** dan bawah highlight **2 px**; pusat `(233,468)` vs `(163.5,456.5)` → **dx 69.5, dy 11.5**.
- **Pitch 5 label menu**: `76/69/73/66 px` (rentang 66–76).
- **Ikon menu**: ukuran `46/47/40/45/37 px`; pusat x `57/56.5/61/58.5/57.5` (rentang **4.5 px**); pusat y ikon `382/453.5/525/600.5/664.5` vs pusat y label `392/468/537/610/676` → ikon **9.5–14.5 px** di atas pusat teks.
- **Topbar**: pusat y `57` (user) / `65.5` (akun) / `58` (bell) / `71` (panah) / `66` (tanggal) → rentang **14 px**.
- **Panah topbar**: frame `23×46` di `(1425,48)` → kanan `1448`, keluar root **8 px** (`clipsContent` frame & root true); vector root-local `(1443.37,83.44)..(1457.05,108.30)`; overflow frame **9.0465 kanan / 14.2983 bawah**; keluar root kanan **17.046 px**.
- **Garis pembatas `118:290`**: `(358,115)` 1082×2 → tepi kanan **1440**, tepat di tepi root (tidak overflow).

### 7.3 Logo dan kartu info header

- **Logo**: frame `69×69` `122..191 × 142..211`; image `98×63` `108..206 × 135..198`; overlap image–frame **69×56 px**. Vector logo `57.5×57.5` di `(127.75,147.75)`: margin **5.75** tiap sisi di dalam frame.
- **Hamburger**: frame `54×54` `20..74 × 46..100`; vector `40.5×31.5` di `(26.75,57.25)` (sisa kanan 6.75, bawah 11.25); jarak hamburger → frame logo **x 48, y 42**; → image **x 34, y 35**.
- **Kartu `118:500`**: `(411,134)` 963×288, r30, stroke `#dce2e7` w1, shadow `#61b55c80` r4 (0,4) 0.5.
- **Teks `118:291`**: `(561,147)` 435×252 → margin kiri 150, atas 13, kanan 378, bawah 23.
- **Badge `118:543`**: 99×99 r60; anak `118:547` 99×99 di `(440,226)` → overflow **kanan 6, bawah 3**; panah `118:544` 48×48 di `(514,249)` → overflow **kanan 29, bawah 0**. Gap badge → teks **28 px** (bandingkan `Desktop - 21`: badge `111:415` kanan 492 → banner `111:419` di 493 = **1 px**).
- **Ikon pendukung** (urut y): `118:554` (1169,160) 9×9 → `118:538` (562,189) 24×24 → `118:531` (561,226) 24×24 → `118:541` (566,265) 20×20 (vector `118:542` stroke `#000000` w2 15×15 di `(568.5,267.5)`) → `118:569` (559,301) 30×12 (5 vector stroke `#000000` w1.5) → `140:1469` (560,363) 29×29; pitch **29/37/39/36/62**.
- **Overlap bbox ikon pendukung dengan box teks `118:291`** (561..996 × 147..399): `118:538` 24×24; `118:531` 24×24; `118:541` 20×20; `118:569` 28×12; `140:1469` 28×29; `118:554` 0×9 (x di luar teks). Teks memakai indentasi 9 spasi dan `lineHeight` tidak tersedia → baris tidak dapat dipetakan → **risiko**, bukan bukti tabrakan.
- **Chip `118:552`**: `(1148,150)` 180×30; `116:80` `(1190,156)` 123×17 → overflow **0/0**; pusat **dx 13.5, dy -0.5**; titik `118:554` (1169,160) 9×9.
- **Tombol `119:668`**: `(1084,307)` 261×59 r15 stroke `#0c6b53` w2 shadow `#005c4b` op1; teks `119:670` `(1144,322)` 201×38 → overflow **0/0**; pusat **dx 30, dy 4.5**; padding kiri teks **60**, kanan **0**; ikon `119:679` `(1095,317)` 42×42 (padding kiri 11), grup `119:680` `(1102,322.25)` 28×31.5; gap ikon → teks **7 px**; gabungan ikon+teks **x 1095..1345 = 250 px** di tombol 261 (kiri 11, kanan 0).
- **Jarak**: kartu → divider **17 px**; kartu → bawah teks akun topbar **29 px**; kartu → tabel **15 px**.

### 7.4 Tabel

- **`Frame 4`** `(411,437)` 966×525 vs kartu `118:292` `(411,437)` 963×525 → frame **lebih lebar 3 px** ke kanan; tinggi sama.
- **Latar header**: `118:377` 963×77 r10 dan `118:378` 963×21 r0 di `(411,493)` → **berbeda**, overlap bbox **963×21** (bawah rata di 514).
- **5 teks header**: `118:379` (430,465); `118:380` (589,465) 145×52; `118:381` (816,462); `118:382` (1116,465); `118:384` (1275,465). Overflow bawah terhadap latar header: **3 px** untuk `379`/`380`/`382`/`384`, **0 px** untuk `381`. `Aksi` `118:384` melewati kartu **21 px** kanan. Tidak ada overlap bbox antar header.
- **6 divider** `118:385`–`118:390`: x `416..1369` (panjang **953**), y `578/641/704/767/830/893` → **semua di dalam** kartu dan root.
- **6 baris**: nomor y `532/602/661/729/785/851` → pitch **70/59/68/56/66**.
- **Posisi kolom**: nomor x 472/471×5; tanggal x 588/588/589/588/588/588; sub materi x 754×3 (bertumpuk), 757×3, 759; status x 1099×4, 1135, 1114; eye x 1251 (baris 5: 1250); edit x 1321.
- **Selisih pusat header − data**: Pertemuan **+6/+7**; Tanggal **-16/-17**; Sub Materi **-23/-26/-28**; Status **+16/-20/+1**; Aksi: eye pusat **1275** = **+60** dari header 1335, edit pusat **1338** = **-3** (dua ikon, bukan satu kesalahan).
- **Sub materi baris 1 bertumpuk 3 lapis**: `118:403`, `118:610`, `118:612` identik di `(754,525)` 290×34, sibling 40/41/42.
- **Baris 3**: `-` `118:608` di `(857,669)` 141×34 → pusat 927.5 vs header Sub Materi 876 = **+51.5**; vs sub materi lain (x 754-759) = **+98..103**.
- **Chip status vs teks**: overflow kanan/bawah `0/0` (dx 5, dy -1), **`30/0`** (dx 41, dy 0), **`9/0`** (dx 20, dy 1), `0/0` (5,-1), `0/0` (5,0), `0/0` (5,0) untuk `118:409/416`, `118:588/590`, `118:592/594`, `118:596/598`, `118:600/602`, `118:604/606`.
- **Ikon aksi**: eye y `524/587/651/714/776/841` (pitch 63/64/63/62/65); edit y `530/592/656/719/782/847` (pitch 62/64/63/63/65); gap eye → edit x **22/23**, dy **6/5/5/5/6/6**; rantai frame bersarang per baris 1–6: **eye 1/1/2/2/4/4**, **edit 1/1/1/4/4/4** (total 2/2/3/6/8/8 frame).

### 7.5 Pagination

- **6 kotak** `118:293`–`118:298`: x `760/802/844/886/928/970`, y 909, 35×33, r2, stroke `#000000` w1 (jarak kiri 42, gap 7).
- **4 label vs kotak terdekat**: `118:491` → kotak 2 (dx 0.5, dy 0); `118:488` → kotak 3 (0.5, 0); `118:490` → kotak 4 (0.5, **-5**); `118:489` → kotak 5 (-1.5, -1). **Kotak 1 dan 6 kosong**; tidak ada kotak duplikat.
- **Panah kiri** `118:371` `(785,944)` 18×36 → **18 px di bawah kartu/Frame 4** (bawah 980 vs 962); vector `118:372` keluar frame **7.08 kanan / 11.19 bawah**.
- **Panah kanan** `118:373` `(980,908)` 18×36 → **overlap kotak 6 18×33**; vector `118:374` keluar frame **7.08/11.19**.

### 7.6 Overlap, overflow, dan clipping

| Node | Fakta geometri |
|---|---|
| `143:885`, `143:895` | Sidebar keluar root 22/0/86; highlight keluar kiri 9; root clip true |
| `143:906` vs `143:895` | Label lewat kanan highlight 20 px, bawah 2 px; pusat dx 69.5, dy 11.5 |
| `118:287`, `118:288` | Frame keluar root 8 px; vector keluar frame 9.0465/14.2983 px dan root 17.046 px |
| `118:372` vs `118:371`; `118:374` vs `118:373` | Vector keluar frame 7.08/11.19 px |
| `143:893` vs `143:887` | Overlap bbox 69×56 px |
| `118:547` vs `118:543`; `118:544` vs `118:543` | Overflow kanan/bawah 6/3; kanan 29/0 |
| `118:384` vs `118:292` | Overflow kanan 21 px |
| `118:377` vs `118:378` | Overlap bbox 963×21 px |
| `118:403`, `118:610`, `118:612` | Bertumpuk identik 290×34 di posisi sama (3 lapis) |
| `118:588`/`118:590`; `118:592`/`118:594` | Teks status lewat chip kanan 30 px; 9 px |
| `118:373` vs `118:298` | Overlap 18×33 px |
| `118:371` vs `118:292` | Panah 18 px di bawah kartu |

Overlap/overflow di atas adalah **geometri bounding box metadata**, bukan bukti glyph sudah bertabrakan/terpotong. Verifikasi render diperlukan.

### 7.7 Alignment yang relatif baik

- Kartu tabel `118:292` dan `Frame 4` sama-sama mulai di `x=411`; seluruh 6 divider berada di dalam kartu.
- Sidebar berakhir `x=358`; divider dimulai `358`; tanggal dimulai `393` → jarak 35 px dari sidebar.
- Kotak pagination berjarak tetap 42 px (gap 7 px).
- Chip status memuat teksnya pada 4 dari 6 baris (overflow 0/0); tombol `Lakukan Absensi` memuat teksnya (0/0).
- Konten tabel berakhir `y=962`; root `1024` → 62 px ruang bawah.
- Root `clipsContent:true`.

## 8. Temuan Terkonfirmasi dari Metadata (17 Temuan) (G)

Seluruh overlap/overflow di bawah adalah **geometri bounding box metadata**, bukan bukti glyph bertabrakan atau tampilan terpotong. Total temuan metadata **Desktop - 22 = 17** (`T-01`–`T-17`; **P1 = 2, P2 = 5, P3 = 10**); setiap temuan punya padanan potensi visual `V-01`–`V-17` di §9.1.

**Konfirmasi 11 pola sistemik** (pola yang tidak ada ditulis tanpa ID):

| Pola | Ada? | Node ID / angka | Prioritas |
|---|---|---|---|
| 1. Panah topbar ter-clip | **ADA** (T-04) | `118:287`/`118:288`; frame keluar root 8 px; vector keluar frame 9.0465/14.2983, root 17.046 | P2 |
| 2. Highlight menu aktif 1.86:1 (gabung overflow label) | **ADA** (T-01) | `143:895`/`143:906`; 1.86:1; +20 kanan/+2 bawah; dx 69.5/dy 11.5 | P1 |
| 3. Sidebar/highlight keluar root | **ADA** (T-03) | `143:885` kiri 22/bawah 86; `143:895` kiri 9 | P2 |
| 4. Ikon sidebar tidak seragam | **ADA** (T-08) | ukuran 46/47/40/45/37; pusat x rentang 4.5; pitch 66–76; dy 9.5–14.5 | P3 |
| 5. Hidden fill putih | **ADA** (T-09) | 50 node (48 FRAME + 2 INSTANCE) | P3 |
| 6. Logo image + frame overlap | **ADA** (T-10) | `143:887`/`143:893`; overlap **69×56** (pola 69×57; frame ini 69×56) | P3 |
| 7. Topbar tidak sejajar vertikal | **ADA** (T-11) | pusat y 57–71, rentang 14 | P3 |
| 8. Vector panah melewati frame induk | **ADA** (T-05) | 23×46 `118:288` 9.0465/14.2983; 18×36 `118:372`, `118:374` 7.08/11.19 | P2 |
| 9. Divider tabel keluar kartu | **TIDAK** | 6 divider `118:385`–`118:390` x 416..1369 di dalam kartu `118:292` dan root | - |
| 10. Pagination kotak duplikat/kosong | **ADA** (T-02) | 6 kotak `118:293`–`118:298`; 4 label; kotak 1 & 6 kosong; panah kanan overlap kotak 6 18×33; panah kiri 18 px di bawah kartu | P1 |
| 11. Palet status tidak konsisten antar frame | **ADA** (T-12) | Berlangsung `#e4efff`/`#1d4ed8` (unik); Belum `#fef3c7`/`#fbbc05`; Selesai `#eef1f4`/`#465362` | P3 |

| ID | Prioritas | Temuan terkonfirmasi | Bukti Node ID dan angka | Dampak / alasan prioritas |
|---|---|---|---|---|
| **T-01** | **P1** | Highlight menu aktif 1.86:1; label melewati highlight. *(pola sistemik 2)* | `143:895` #2dd4c0 345×71; `143:906` putih; rasio **1.86:1**; kanan **20 px**, bawah **2 px**; pusat dx 69.5/dy 11.5. | Navigasi utama berpotensi sulit dibaca. |
| **T-02** | **P1** | Pagination: kotak kosong, label bergeser, panah menumpuk/melewati kartu. *(pola sistemik 10)* | kotak 1 & 6 `118:293`/`118:298` kosong; `118:490` dy -5; `118:489` dx -1.5/dy -1; `118:373` overlap kotak 6 **18×33**; `118:371` **18 px** di bawah kartu; vector 7.08/11.19. | Kontrol navigasi tabel tidak konsisten; P1. |
| **T-03** | **P2** | Sidebar dan highlight keluar root. *(pola sistemik 3)* | `143:885` `-22..358 × 0..1110` → kiri **22**, bawah **86**; `143:895` `-9..336` → kiri **9**; root clip true. | Bleed dekoratif berpotensi ter-clip; P2. |
| **T-04** | **P2** | Panah topbar keluar frame dan root. *(pola sistemik 1)* | `118:287` 23×46 di `(1425,48)` → kanan 1448, keluar root **8 px**; `118:288` keluar root **17.046 px**; frame clipsContent true. | Panah berpotensi terpotong; P2. |
| **T-05** | **P2** | Vector panah melewati frame induk. *(pola sistemik 8)* | `118:288`: **9.0465/14.2983**; `118:372` dan `118:374`: **7.08/11.19**. | Berpotensi ter-clip; P2. |
| **T-06** | **P2** | Kontras `Belum Dimulai` 1.53:1. *(baru)* | `118:594` #fbbc05 di chip `118:592` #fef3c7; 11px SemiBold → **gagal AA** (4.5:1). | Teks status hampir tak terbaca; P2. |
| **T-07** | **P2** | Teks sub materi bertumpuk 3× identik. *(baru)* | `118:403`, `118:610`, `118:612` di `(754,525)` 290×34; sibling 40/41/42; hanya baris 1. | Layer duplikat; edit teks bisa salah target; P2. |
| **T-08** | **P3** | Ikon/label sidebar tidak seragam. *(pola sistemik 4)* | Ukuran `46/47/40/45/37`; pusat x `57/56.5/61/58.5/57.5` (rentang 4.5); pitch `76/69/73/66`; dy `-10/-14.5/-12/-9.5/-11.5`. | Kosmetik; P3. |
| **T-09** | **P3** | 50 hidden fill `#ffffff`. *(pola sistemik 5)* | 48 FRAME + 2 INSTANCE (ID di §4.4). | Berpotensi kotak putih saat render/ekspor; P3. |
| **T-10** | **P3** | Logo image dan frame beririsan. *(pola sistemik 6)* | Frame `143:887` 69×69 `(122,142)`; image `143:893` 98×63 `(108,135)`; overlap **69×56**. | Area logo dekoratif; P3. |
| **T-11** | **P3** | Topbar tidak sejajar vertikal. *(pola sistemik 7)* | Pusat y `57/65.5/58/71/66` untuk `118:289/118:286/118:282/118:287/118:281`; rentang **14**. | Selisih optis; P3. |
| **T-12** | **P3** | Palet status tidak konsisten antar frame. *(pola sistemik 11)* | Berlangsung `#e4efff`/`#1d4ed8` unik; Belum `#fef3c7`/`#fbbc05`; Selesai `#eef1f4`/`#465362`; `#1d4ed8` vs `#1d4ed7` (Desktop - 15) beda 1 digit. | Inkonsistensi token; P3. |
| **T-13** | **P3** | Pitch baris tabel tidak seragam. *(baru)* | Nomor y `532/602/661/729/785/851` → **70/59/68/56/66**. | Ritme tabel tidak konsisten; P3. |
| **T-14** | **P3** | Header tabel tidak sejajar dengan data. *(baru)* | Selisih pusat: Pertemuan +6/+7; Tanggal -16/-17; Sub Materi -23/-26/-28; Status +16/-20/+1; Aksi: eye 1275 = +60, edit 1338 = -3. | Kolom tampak tidak lurus; `textAlign` tidak tersedia; P3. |
| **T-15** | **P3** | Rantai frame ikon aksi bersarang. *(baru)* | eye **1/1/2/2/4/4**, edit **1/1/1/4/4/4** lapis; total frame per baris **2/2/3/6/8/8**. | Node berlebih; P3. |
| **T-16** | **P3** | Shadow tombol pekat. *(baru)* | `119:668` DROP_SHADOW `#005c4b` opacity **1** r4 (0,4) — beda dari `#61b55c80` opacity 0.5. | Shadow berlebih; P3. |
| **T-17** | **P3** | Ikon pendukung kartu info overlap box teks. *(baru)* | `118:538` 24×24; `118:531` 24×24; `118:541` 20×20; `118:569` 28×12; `140:1469` 28×29; pitch 29/37/39/36/62; teks 9 spasi + lineHeight tak tersedia. | Risiko tabrakan glyph tak dapat dipastikan; P3. |

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (17 Potensi) (H)

> Seluruh butir adalah potensi dari metadata/geometri bounding box, **bukan** hasil inspeksi render. Bounding box teks adalah line box, bukan batas glyph.

| ID | Padanan | Prioritas | Potensi masalah visual | Bukti/rujukan | Belum terverifikasi karena |
|---|---|---|---|---|---|
| **V-01** | T-01 | **P1** | Label `Jadwal Mengajar` pada highlight teal tampak pudar dan keluar highlight. | 1.86:1; lewat kanan 20 px, bawah 2 px. | Render aktual dan posisi glyph belum diperiksa; overlap bbox bukan bukti glyph bertabrakan. |
| **V-02** | T-02 | **P1** | Pagination membingungkan: 6 kotak hanya 4 berlabel, kotak 1 & 6 kosong, `...` 5 px lebih tinggi, panah kanan menimpa kotak 6, panah kiri menggantung 18 px di bawah kartu. | §7.5. | Render belum diperiksa; maksud desain kotak kosong belum dikonfirmasi. |
| **V-03** | T-03 | **P2** | Tepi kiri/bawah sidebar dan kiri highlight berpotensi terpotong. | 22/86/9 px; root clip true. | Hasil potongan hanya bisa dipastikan lewat render. |
| **V-04** | T-04 | **P2** | Panah topbar berpotensi terpotong. | Frame 8 px, vector 17.046 px di luar root. | Clipping piksel belum diperiksa. |
| **V-05** | T-05 | **P2** | Ujung vector panah berpotensi ter-clip. | 9.0465/14.2983 dan 7.08/11.19. | Clipping vector belum diperiksa. |
| **V-06** | T-06 | **P2** | `Belum Dimulai` kuning di chip krem tampak hampir tak terbaca. | 1.53:1. | Persepsi keterbacaan butuh render; rasio dari hex solid. |
| **V-07** | T-07 | **P2** | Tiga lapis teks identik berpotensi tampak lebih tebal/double-edge. | `118:403`/`610`/`612` di (754,525). | Perilaku anti-aliasing tumpukan identik belum diuji. |
| **V-08** | T-08 | **P3** | Ikon menu sidebar tampak tidak membentuk kolom/ritme seragam. | Ukuran 37–47; pusat x rentang 4.5; pitch 66–76. | Kesejajaran optis dan glyph aktual belum diperiksa. |
| **V-09** | T-09 | **P3** | 50 hidden fill putih berpotensi muncul sebagai kotak putih saat render atau ekspor; belum terverifikasi. | 50 node fill #ffffff visible:false. | Perilaku renderer terhadap fill `visible:false` belum diuji. |
| **V-10** | T-10 | **P3** | Logo tampak ganda/bergeser. | Overlap 69×56. | Isi IMAGE `143:893` tidak tersedia; render belum diperiksa. |
| **V-11** | T-11 | **P3** | Item topbar tampak tidak sejajar vertikal. | Pusat y 57–71, rentang 14. | Persepsi optis dan render belum diperiksa. |
| **V-12** | T-12 | **P3** | Palet status tampak berbeda antar layar. | Berlangsung `#e4efff`/`#1d4ed8` vs hijau di frame lain. | Perbandingan render lintas layar belum dilakukan; frame pembanding tidak dibaca dalam sesi ini. |
| **V-13** | T-13 | **P3** | Pitch baris tabel tampak tidak berirama. | 70/59/68/56/66. | Render belum diperiksa. |
| **V-14** | T-14 | **P3** | Kolom tabel tampak tidak lurus: Pertemuan +6/+7; Tanggal -16/-17; Sub Materi -23..-28; Status +16/-20/+1; Aksi: eye 1275 (+60 dari pusat header), edit 1338 (-3). | §7.4. | `textAlign` tidak tersedia; header mungkin sengaja left-aligned. |
| **V-15** | T-15 | **P3** | Rantai frame ikon aksi bersarang berpotensi menumpuk ikon identik. | eye 1/1/2/2/4/4; edit 1/1/1/4/4/4. | Render belum diperiksa; maksud tumpukan tidak diketahui. |
| **V-16** | T-16 | **P3** | Shadow tombol `#005c4b` opacity 1 tampak pekat. | `119:668`. | Persepsi shadow butuh render. |
| **V-17** | T-17 | **P3** | Ikon pendukung kartu info berpotensi menimpa teks. | 24×24, 24×24, 20×20, 28×12, 28×29 overlap bbox teks `118:291`. | Belum terverifikasi karena overlap hanya bounding box, `lineHeight` tidak tersedia, dan `textAlign` tidak tersedia untuk 47 teks sehingga baris teks tidak dapat dipetakan ke ikon. |

**Rekap prioritas V: P1 = 2 (`V-01`, `V-02`); P2 = 5 (`V-03`–`V-07`); P3 = 10 (`V-08`–`V-17`). Total 17** — konsisten dengan 17 T.

### 9.2 Perlu Konfirmasi Konten (7 Butir: J.1–J.7) (J)

#### J.1 Hari vs tanggal
- Enam teks tanggal `6 Okt 2026` (`118:397`, `118:580`, `118:578`, `118:584`, `118:576`, `118:582`).
- Kalender: **6 Okt 2026 = Selasa** (aritmetika tanggal Gregorian) — tanggal valid; tidak ada nama hari pada teks ini untuk dibandingkan.
- Konteks: `Kamis, 15 Oktober  2026` (`118:281`) → 15 Okt 2026 = **Kamis** (konsisten).
- Konfirmasi: apakah enam baris memang semua bertanggal sama.

#### J.2 Duplikat
- Sub materi baris 1 bertumpuk **3 lapis** identik: `118:403`, `118:610`, `118:612` di (754,525) 290×34, sibling 40/41/42.
- Pagination: **6 kotak** (`118:293`–`118:298`) tetapi **4 label** (`118:491`, `118:488`, `118:490`, `118:489`); **kotak 1 dan 6 kosong**; tidak ada kotak duplikat.
- Konfirmasi: apakah tumpukan teks dan kotak kosong disengaja.

#### J.3 Bentrok jadwal
- Kartu: `Pertemuan 8/16` (`118:291`), jam `14.00 - 16.00`, `R1 (Dalam Masjid)`, `Total Santri : 20`.
- Tabel: **6 baris** (nomor 1–6) dengan tanggal identik `6 Okt 2026` di semua baris.
- Pagination: label menunjukkan **1, 2, ..., 7** (**7 halaman menurut label; tidak ada teks total halaman**).
- Tiga angka pertemuan berbeda (8/16 di kartu, 6 baris, 7 halaman menurut label) dan enam pertemuan bertanggal sama. Tabel tidak punya kolom jam/ruang, sehingga bentrok jam/ruang per baris tidak dapat diverifikasi. Konfirmasi angka mana yang benar.

#### J.4 Typo/karakter khusus
- `Mutawassit  A` — **spasi ganda** di `118:291`.
- `Sub Materi ` — **spasi akhir** di `118:381`.
- Teks kartu `118:291` memakai **indentasi 9 spasi** pada baris 2–7 (mis. `         Tafsir`).
- Cek cepat header lain: panjang karakter `Pertemuan` 9, `Tanggal` 7, `Status` 6, `Aksi` 4 = panjang persis tanpa spasi → hanya `118:381` yang berspasi akhir.
- Konfirmasi: disengaja atau typo.

#### J.5 Akun
- Kartu menyebut `Welly Zahra M, Kom` (`118:291`); topbar/sidebar menyebut `Guru` / `wellyzahra@gmail.com` (`118:286`, `143:890`).
- Konsisten (nama tampilan vs peran+email); konfirmasi hanya jika gelar `M, Kom` harus muncul di topbar.

#### J.6 State UI
- Chip status frame ini: `Sedang Berlangsung` biru **#1d4ed8/#e4efff** (`118:416`, `118:598`, `118:602`, `118:606`, `116:80`; chip `118:409`, `118:596`, `118:600`, `118:604`, `118:552`); `Belum Dimulai` **#fbbc05/#fef3c7** (`118:594`/`118:592`); `Selesai` **#465362/#eef1f4** (`118:590`/`118:588`).
- **#1d4ed8 vs #1d4ed7** (tombol Ya Desktop - 15) — selisih **1 digit hex**. Konfirmasi token mana yang benar.

#### J.7 Ruang kosong
- Sidebar: bawah **86 px** (1110 vs root 1024).
- Highlight: kiri **9 px**.
- Panah topbar: kanan **8 px** (frame berakhir 1448 vs root 1440).
- Panah pagination kiri: **18 px** di bawah kartu/Frame 4 (bawah 980 vs 962).
- Konfirmasi: apakah bleed/offset ini disengaja.

Verifikasi konsistensi: **17 V** (P1=2, P2=5, P3=10) berpasangan satu-satu dengan **17 T** (P1=2, P2=5, P3=10), dan **7 butir J** (`J.1`–`J.7`).

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

### 10.1 Kendala pembacaan FigCraft

- **0 node gagal dibaca**: seluruh **209 node** berhasil dihitung.
- **Tidak ada timeout.** Respons root terdegradasi ke `standard` karena 23 child langsung; 9 subtree ikon ter-truncate dan dibaca ulang langsung (25 node tambahan, tidak ada yang gagal).
- `get_current_page` gagal karena respons **430 KB** melebihi batas **49 KB**; daftar frame mengacu `point.md`.
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel; seluruh kesimpulan visual masih potensi dari metadata.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, clipping piksel, posisi glyph, hasil blend opacity, dan shadow belum diperiksa.
2. **Text alignment dan glyph**: `textAlign` tidak dikembalikan untuk **47/47** teks: `118:281, 118:286, 118:291, 118:379, 118:380, 118:381, 118:382, 118:384, 118:391-118:396, 118:397, 118:576, 118:578, 118:580, 118:582, 118:584, 118:403, 118:608, 118:610, 118:612, 118:614, 118:616, 118:618, 118:620, 118:416, 118:590, 118:594, 118:598, 118:602, 118:606, 118:488, 118:489, 118:490, 118:491, 116:80, 119:670, 143:889, 143:890, 143:900, 143:906, 143:907, 143:908, 143:909`.
3. **Metadata font tidak lengkap**: `fontSize` hilang pada **3** node (`118:286`, `118:291`, `143:890`); `fontName` hilang pada **1** node (`118:291`); `lineHeight` tidak tersedia pada **1** node (`118:291`).
4. **`textAutoResize`**: `HEIGHT` pada **1** node (`118:291`); `NONE` pada 46 lainnya.
5. **Prototype/interaksi**: `reactions` tidak dikembalikan untuk seluruh 209 node; tujuan navigasi, hover/focus/disabled/loading, dan perilaku elemen tidak diketahui.
6. **Auto Layout dan constraints**: `layoutMode`/`layoutAlign`/`constraints` tidak dikembalikan untuk node mana pun.
7. **Komponen**: `componentId`/`componentSetId` tidak dikembalikan untuk 2 INSTANCE (`118:289`, `143:886`); override dan properti instance tidak dirinci.
8. **Design token/style**: `boundVariables` dan referensi `styles` tidak dikembalikan untuk seluruh node.
9. **Isi aset gambar**: `143:893` hanya memiliki fill `IMAGE` (`{type, visible, opacity}`) tanpa imageHash/konten/URL/alt.
10. **`absoluteBoundingBox`**: tidak tersedia; semua koordinat memakai x/y relatif parent dengan konvensi root-local.
11. **Stroke**: `strokeAlign`/`dashPattern` tidak tersedia untuk 20 entri stroke.
12. **Perilaku fill hidden**: 50 fill `#ffffff` `visible:false` diketahui dari metadata, tetapi apakah benar-benar tidak tampil di semua renderer/ekspor belum diuji.
13. **Batas visual**: clipping, tabrakan glyph, perataan teks, persepsi kontras, urutan z visual, isi image/vector, dan status data dummy tidak dapat dipastikan tanpa render.

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **209 node** (1 root + 23 child langsung + 185 internal); **47 node `TEXT`** (835 karakter); **57 node berchild**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **17** (`T-01`–`T-17`; P1 = 2, P2 = 5, P3 = 10).
- **Potensi masalah visual belum diverifikasi**: **17** (`V-01`–`V-17`; P1 = 2, P2 = 5, P3 = 10).
- **Total temuan + potensi visual**: **34**.
- **Perlu konfirmasi konten**: **7 butir** (`J.1`–`J.7`, §9.2).
- **Total butir audit**: **41** (17 temuan metadata + 17 potensi visual + 7 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 2 (`T-01`, `T-02`) | 2 (`V-01`, `V-02`) | 4 | Kontras menu aktif; pagination kosong/overlap. |
| **P2** | 5 (`T-03`–`T-07`) | 5 (`V-03`–`V-07`) | 10 | Sidebar/highlight, panah topbar, vector overshoot, kontras Belum 1.53:1, teks 3 lapis. |
| **P3** | 10 (`T-08`–`T-17`) | 10 (`V-08`–`V-17`) | 20 | Ikon sidebar, hidden fill, logo, topbar, palet, pitch baris, header vs data, rantai ikon, shadow, ikon kartu info. |
| **Total** | **17** | **17** | **34** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** — periksa menu aktif `Jadwal Mengajar` (`T-01`) dan pagination (`T-02`).
2. **Perbaiki kontras menu aktif (P1)** — ubah teks `143:906` atau highlight `143:895`; selaraskan label (kanan 20 px, bawah 2 px).
3. **Rapikan pagination (P1)** — isi kotak 1 & 6 atau kurangi jumlah kotak; sejajarkan `118:490` (dy -5) dan `118:489`; geser panah kiri masuk kartu (18 px); hindari panah kanan menimpa kotak 6 (18×33).
4. **Perbaiki kontras `Belum Dimulai` (P2)** — `118:594` #fbbc05 di `118:592` #fef3c7 = 1.53:1.
5. **Hapus 2 lapis duplikat sub materi (P2)** — sisakan satu dari `118:403`/`118:610`/`118:612`.
6. **Rapikan geometri P2** — sidebar/highlight (`T-03`), panah topbar & vector (`T-04`, `T-05`).
7. **Rapikan P3** — ikon sidebar (`T-08`), hidden fill (`T-09`), logo (`T-10`), topbar (`T-11`), token palet (`T-12`), pitch baris (`T-13`), header vs data (`T-14`), rantai ikon (`T-15`), shadow tombol (`T-16`), ikon kartu info (`T-17`).
8. **Konfirmasi konten (J.1–J.7)** sebelum desain dijadikan acuan final.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** — seluruh **209 node** (1 root + 23 child langsung + 185 internal) berhasil dibaca; identitas frame, fungsi halaman, hierarki, **47 teks**, warna, properti visual, geometri, dan kontras telah didokumentasikan. Total temuan metadata **17** (P1 = 2, P2 = 5, P3 = 10).
- **Audit visual: belum lengkap** — belum ada pemeriksaan screenshot/render, sehingga **17 potensi visual** (`V-01`–`V-17`) tetap berstatus potensi.
- **Konten**: **7 butir** perlu konfirmasi (`J.1`–`J.7`).
- **Hubungan halaman**: `Desktop - 22` adalah halaman peran **Guru** (lima menu sidebar, aktif Jadwal Mengajar) berisi halaman Jadwal Mengajar: detail satu pertemuan dengan kartu info, tabel sub-materi, tombol absensi, dan pagination; halaman penuh baru tanpa judul halaman. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-22.md`.
