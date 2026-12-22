# Audit Desain Figma — Halaman Absensi Guru (`Desktop - 18`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 18** (`96:512`) · Tanggal audit: 2026-12-21.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan dilakukan menggunakan `ping`, `get_mode`, dan `nodes(method: "get")` per node; laporan disusun dari metadata FigCraft. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Rujukan silang: halaman ini adalah **halaman baru Absensi Guru** yang berdiri sendiri, **bukan kembaran struktur Desktop - 17** (37 vs 91 child langsung; tanpa filter/search). Hubungan dengan kartu **`ABSENSI GURU`** di hub Laporan **Desktop - 14 (`87:2407`)** masih berupa **hipotesis** karena data prototype tidak tersedia. Satu-satunya pasangan kembar yang tercatat adalah **Desktop - 16 & Desktop - 17**; **Desktop - 18 berdiri sendiri** — lihat §2 dan J.9.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **4 ms**). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**.

| No | Nama Frame | Node ID | Ukuran | Status sebelum audit Desktop - 18 |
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
| 16 | Desktop - 18 | `96:512` | 1440×1024 | Belum diaudit (diaudit di dokumen ini) |
| 17 | Desktop - 19 | `107:71` | 1440×1024 | Belum diaudit |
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
- Sudah diaudit sebelum dokumen ini: **15** (Desktop - 1–7, 9, 10, 11, 13, 14, 15, 16, 17).
- Belum diaudit sebelum dokumen ini: **17** (Desktop - 18, 19, 21–25, 27–36).
- **Desktop - 8: tidak ditemukan.**
- **Desktop - 12: tidak ditemukan.**
- Nomor lain yang juga tidak ditemukan di Page 1: **Desktop - 20** dan **Desktop - 26**.
- Setelah audit Desktop - 18: progres **16 dari 32 frame**; frame berikutnya sesuai urutan Page 1 adalah **Desktop - 19 (`107:71`)**.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **4 ms** |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `96:512`, nama `Desktop - 18`, tipe `FRAME` |
| Posisi root di page | Tidak tercatat pada ringkasan audit Tahap 1–4 |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **24 node** (`#ffffff`, `visible:false` pada fill) pada 22 FRAME non-root + 2 INSTANCE |
| Jumlah child langsung | **37 node** (13 `TEXT` + 24 non-teks) |
| Total node unik | **155 node** = 1 root + 37 child langsung + 117 node internal |
| Kedalaman maksimum | Level 4 di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 37; depth 2 = 96; depth 3 = 14; depth 4 = 7 |
| Node gagal diperoleh | **0 node unik** — seluruh 155 node berhasil dibaca |

Distribusi tipe seluruh 155 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 24 | 1 | 14 | 9 |
| `RECTANGLE` | 34 | 0 | 5 | 29 |
| `INSTANCE` | 2 | 0 | 2 | 0 |
| `VECTOR` | 38 | 0 | 2 | 36 |
| `TEXT` | 53 | 0 | 13 | 40 |
| `GROUP` | 4 | 0 | 1 | 3 |
| **Total** | **155** | **1** | **37** | **117** |

- **0 node** `visible:false`; seluruh node visible true.
- **24 hidden fill** `#ffffff` (`visible:false` pada fill): 22 FRAME (`96:515`, `96:519`, `96:525`, `96:537`, `96:539`, `96:541`, `96:543`, `96:545`, `96:550`, `96:553`, `96:558`, `96:559`, `96:592`, `135:434`, `135:436`, `135:438`, `135:442`, `135:448`, `135:450`, `136:459`, `136:495`, `136:497`) + 2 INSTANCE (`96:514`, `96:552`).
- Tidak ada `layoutMode`, padding Auto Layout, `itemSpacing`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.

## 2. Fungsi dan Isi Halaman (A)

Berdasarkan metadata yang ditemukan, `Desktop - 18` adalah **halaman baru** admin **Absensi Guru** yang menampilkan **kartu informasi guru** dan **tabel absensi/pertemuan guru** beserta aksi `Detail` dan pagination. Halaman merupakan frame top-level baru (bukan variasi state/modal dan bukan di dalam frame induk). Berbeda dari `Desktop - 17` (Absensi Santri), frame ini **tidak memiliki filter maupun search**; jumlah child langsungnya **37** vs **91** pada Desktop - 17, sehingga **hipotesis "kembaran struktur Desktop - 17" tidak didukung data dan ditolak**. Halaman ini berdiri sendiri; satu-satunya pasangan kembar yang tercatat adalah Desktop - 16 & Desktop - 17.

- **Judul halaman**: `Absensi Guru` / `Kelola Absensi Guru TQA Darussalam` (`96:561`, mixed run dalam satu node teks).
- **Peran pengguna**: admin — akun `Admin` / `wellyzahra@gmail.com` muncul di sidebar (`96:518`) dan topbar (`96:549`).
- **Rujukan hub Laporan**: kartu `ABSENSI GURU` tercatat pada hub Laporan **Desktop - 14 (`87:2407`)**; hubungan halaman ini sebagai tujuan kartu tersebut masih **hipotesis** karena data prototype/reactions tidak tersedia.
- **Sidebar**:
  - Background `96:513` hijau `#0c6b53`; highlight menu aktif `96:683` `#2dd4c0` berada di belakang menu **Laporan** (`96:535`), bukan menu bernama `Absensi Guru`; instance ikon user `96:514`; frame logo `96:515` **kosong (0 child)**, hidden fill; image `96:521` (`IMAGE`, 98×63); vector logo `96:516` (57.5×57.5, stroke `#ffffff`); hamburger `96:519` (+vector `96:520`); brand `TQA Darussalam` (`96:517`); akun admin (`96:518`); 6 frame ikon menu (`96:525`, `96:537`, `96:539`, `96:541`, `96:543`, `96:545`); menu Dashboard `96:524`, Kelola User `96:531`, Mata Pelajaran `96:532`, Kelola kelas `96:533`, Kelola Jadwal `96:534`, Laporan `96:535`, Logout `96:536`.
- **Topbar**: tanggal `Kamis, 15 Oktober  2026` (`96:548`, dua spasi sebelum `2026`), akun admin `96:549`, frame panah `96:550` → vector `96:551`, instance user `96:552` (+2 vector), frame ikon topbar `96:553` (40×40, hidden fill; 1 child group `96:554` dengan 2 vector `96:555`/`96:556`), dan garis pemisah topbar (1 RECTANGLE langsung root).
- **Heading**: frame lingkaran luar `96:558` (99×99, r60, hidden fill) berisi oval `96:523` (78×71, `#e5f4f1`, r99, opacity 0.99); frame panah `96:559` (48×48, hidden fill) + vector `96:560` (`#0c6b53` stroke sw4); teks heading `96:561`.
- **Kartu guru `Group 5` (`135:431`, 963×206, bounds `425..1388 × 245..451`)**:
  - Kartu `135:432` putih radius 30, stroke `#dce2e7` sw1, DROP_SHADOW `#61b55c80`.
  - Ikon besar `135:434` (frame 105.909×105.909, hidden fill, 2 vector) di `(448.547,296.762)`.
  - Teks guru `135:433`: `Welly Zahra M, Kom` / NIP `2006177724682` / `Senin` / `Mutawassit A` / `Tafsir` / `14.00 - 15.00` (6 baris; baris 2–6 diawali 9 spasi; 117 karakter).
  - Lima ikon pendukung: `136:459` (23.599×23.599, 3 child), `135:442` (19.256×19.256, 1 child), `135:438` (21.396×21.396, 1 child), `135:448` (17.117×17.117, 1 child), `135:450` (18.186×18.186, 1 child).
  - Tiga aksi **Export** (`136:586` background 245×54, `136:588` teks `Export`, `136:592` frame ikon 45×45 + 2 vector) secara **geometris berada di dalam kartu guru** tetapi merupakan **child langsung root**, bukan child `Group 5`.
- **Tabel absensi `Frame 5` (`136:466`, 966×525, `clipsContent:false`)**:
  - Kartu tabel `136:467` (963×525, putih, r10, DROP_SHADOW `#61b55c80`; stroke tidak tercatat pada ringkasan Tahap 1–4).
  - Header ganda: strip `136:499` (963×77, `#f1f7f5`, r10) dan strip `136:500` (963×21, r0) yang saling overlap `963×21 px = 20223 px2`.
  - Lima header kolom: `Pertemuan`, `Tanggal`, `Jam`, `Status`, `Aksi` (`136:501`–`136:505`).
  - Enam baris data dengan 6 divider (`136:506`–`136:511`) dan 6 status pill (`136:530`–`136:535`): nomor 1–6, tanggal `6 Okt 2026` (semua baris), jam `14.00 - 16.00` (semua baris), status `Hadir` baris 1–5 (`#096147`) dan `Tidak Hadir` baris 6 (`#a51f23`), serta tombol `Detail` (`136:617`, `136:625`, `136:637`, `136:631`, `136:623`, `136:635`).
  - Pagination di dalam `Frame 5`: 6 kotak `35×33` (`136:468`–`136:473`, r2, stroke `#000000`), 4 label (`1`, `2`, `...`, `7`), dan 2 frame panah 18×36 (`136:495`, `136:497`) dengan vector `136:496`/`136:498`.
- Tidak ditemukan modal, dropdown terbuka, empty state, error state, loading state, atau footer. State UI statis default.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `96:512` memiliki **37 child langsung**: 23 node sidebar/nav, 5 node topbar, 1 divider, 3 node heading, `Group 5` (`135:431`), `Frame 5` (`136:466`), dan 3 node Export (`136:586`, `136:588`, `136:592`).
- **Tidak ada wrapper halaman**; struktur mayoritas datar dan posisi diatur manual. Dua container utama adalah `Group 5` (kartu guru) dan `Frame 5` (tabel + pagination, `clipsContent:false`).
- **53 node `TEXT`**: 13 child langsung root + 40 internal (1 di `Group 5` + 39 di `Frame 5`).
- **`Group 5` (`135:431`)**: GROUP, global `(425,245)`, 963×206; total **25 node termasuk dirinya** (8 child langsung + 24 descendant; 24 node turunan). Distribusi tipe subtree: `GROUP` 3, `FRAME` 7, `VECTOR` 13, `TEXT` 1, `RECTANGLE` 1.
- **`Frame 5` (`136:466`)**: FRAME, global `(425,474)`, 966×525, `clipsContent:false`; total **71 node termasuk dirinya** (68 child langsung + 70 descendant). Distribusi tipe subtree: `FRAME` 3, `TEXT` 39, `RECTANGLE` 27, `VECTOR` 2.
- **Export**: 3 child langsung root (`136:586` RECTANGLE, `136:588` TEXT, `136:592` FRAME + 2 vector turunan) = subtree **5 node**; semuanya berada secara geometris di dalam kartu guru `135:432`, tetapi bukan bagian dari `Group 5`.
- **2 INSTANCE**: `96:514` (ikon user sidebar, 2 vector turunan) dan `96:552` (ikon user topbar, 2 vector turunan), keduanya `qlementine-icons:user-16`.
- **4 GROUP**: `135:431` (`Group 5`), `135:443`, `135:451`, dan `96:554` (di area ikon topbar `96:553`).
- **24 hidden fill** `#ffffff` pada 22 FRAME + 2 INSTANCE (lihat §1 dan §8 T-15).
- **Rantai terdalam**: 7 node berada di depth 4; rincian rantai tidak dirinci terpisah pada ringkasan Tahap 1–4, namun seluruh 155 node telah dihitung.
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root | Internal | Total node |
|---|---:|---:|---:|
| Root frame | 1 | 0 | 1 |
| Sidebar/nav (bg, highlight, instance, frame logo, image, vector logo, hamburger, 6 frame ikon, 1 vector ikon bebas, 9 teks) | 23 | 13 | 36 |
| Topbar (2 teks, frame panah + vector, instance user + 2 vector, frame ikon + group + 2 vector) | 5 | 6 | 11 |
| Divider | 1 | 0 | 1 |
| Heading (frame luar + oval, frame panah + vector, teks) | 3 | 2 | 5 |
| Kartu guru (`Group 5` + turunan) | 1 | 24 | 25 |
| Tabel + pagination (`Frame 5` + turunan) | 1 | 70 | 71 |
| Export (background, teks, frame ikon + 2 vector) | 3 | 2 | 5 |
| **Total** | **37** | **117** | **155** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 18 (96:512, FRAME 1440×1024, clipsContent:true, 37 child langsung)
├─ Sidebar (23 child): 96:513 bg; 96:683 highlight; 96:515 FRAME logo (0 child);
│  96:521 image; 96:516 VECTOR logo; 96:519 hamburger (→96:520);
│  96:514 INSTANCE user (+2 vector); 96:525 (+4 vector); 96:537; 96:539;
│  96:541; 96:543; 96:545 (+2 vector); 1 VECTOR ikon bebas; 9 teks
├─ Topbar (5 child): 96:548 tanggal; 96:549 akun; 96:550 FRAME panah (+96:551);
│  96:552 INSTANCE user (+2 vector); 96:553 FRAME ikon (→96:554 GROUP → 96:555/96:556)
├─ Divider (1): RECTANGLE garis pemisah topbar
├─ Heading (3): 96:558 FRAME luar (→96:523 oval); 96:559 FRAME panah (→96:560 vector);
│  96:561 teks
├─ Group 5 (135:431, 963×206, 25 node subtree):
│  135:432 kartu; 135:434 FRAME ikon (→2 vector); 135:433 teks;
│  136:459 (+3 vector); 135:442; 135:438; 135:448; 135:450; group 135:443/135:451;
│  total 13 vector + 7 FRAME + 3 GROUP + 1 RECTANGLE + 1 TEXT
├─ Frame 5 (136:466, 966×525, clipsContent:false, 71 node subtree):
│  136:467 kartu; 136:499 + 136:500 header ganda; 136:506–511 divider;
│  136:530–535 status pill; 136:615/619/621/627/629/633 latar Detail;
│  136:468–473 kotak pagination; 136:495 (+136:496), 136:497 (+136:498);
│  39 teks (5 header, 6 nomor, 6 tanggal, 6 jam, 6 status, 6 Detail, 4 pagination)
└─ Export (3 child langsung di root): 136:586 background; 136:588 teks;
   136:592 FRAME ikon (+2 vector)
```

## 4. Inventaris Komponen Non-Teks (102 Node) (C)

> Seluruh **53 node `TEXT`** dirinci pada §5. Bagian ini memuat **102 node non-teks** = root 1 + 24 child langsung non-teks + 77 internal. Koordinat child langsung root ditulis dalam koordinat root; koordinat node di dalam `Group 5`/`Frame 5` mengikuti koordinat global yang tercatat. Posisi yang tidak dicantumkan berarti tidak dirinci pada ringkasan Tahap 1–4.

### 4.1 Child Langsung Root Non-Teks — Sidebar (14 node)

| Kelompok | Jumlah | Node ID | Tipe | Posisi | Ukuran | Properti / peran |
|---|---:|---|---|---|---|---|
| Background sidebar | 1 | `96:513` | RECTANGLE | `(-22,-20)` | 380×1110 | fill `#0c6b53`, r5; keluar root 22/20/66 |
| Highlight menu aktif | 1 | `96:683` | RECTANGLE | `(-9,685)` | 345×71 | fill `#2dd4c0`, r5; keluar root kiri 9 |
| Frame logo | 1 | `96:515` | FRAME | `(24,111)` | 69×69 | hidden fill `#ffffff`; **0 child** (kosong) |
| Image logo | 1 | `96:521` | RECTANGLE | `(127,114)` | 98×63 | fill `IMAGE`; isi tidak tersedia |
| Vector logo | 1 | `96:516` | VECTOR | `(146,127)` | 57.5×57.5 | stroke `#ffffff` sw2; overlap image 57.5×50 px = **2875 px2**; turun 7.5 px di bawah image |
| Hamburger | 1 | `96:519` | FRAME | — | 54×54 | hidden fill `#ffffff`; child `96:520` VECTOR 40.5×31.5 stroke `#ffffff` sw5 |
| Instance ikon user sidebar | 1 | `96:514` | INSTANCE | `(27,254)` | 61×55 | hidden fill `#ffffff`; `qlementine-icons:user-16`; 2 vector internal `I96:514;14:14`, `I96:514;14:15` |
| Ikon menu 1 | 1 | `96:525` | FRAME | — | 46×46 | hidden fill `#ffffff`; 4 VECTOR |
| Ikon menu 2 | 1 | `96:537` | FRAME | — | 41×41 | hidden fill `#ffffff`; 1 VECTOR |
| Ikon menu 3 | 1 | `96:539` | FRAME | — | 36×36 | hidden fill `#ffffff`; 1 VECTOR |
| Ikon menu 4 | 1 | `96:541` | FRAME | — | 36×36 | hidden fill `#ffffff`; 1 VECTOR |
| Ikon menu 5 | 1 | `96:543` | FRAME | — | 29×29 | hidden fill `#ffffff`; 1 VECTOR |
| Ikon menu 6 | 1 | `96:545` | FRAME | — | 37×37 | hidden fill `#ffffff`; 2 VECTOR |
| Ikon menu bebas | 1 | Tidak dirinci pada ringkasan Tahap 1–4 | VECTOR | — | — | 1 VECTOR langsung root; melengkapi 7 ikon menu sidebar |
| **Total** | **14** | | | | | |

Teks sidebar (`96:517`, `96:518`, `96:524`, `96:531`–`96:536`) dirinci di §5.

### 4.2 Child Langsung Root Non-Teks — Topbar, Divider, dan Heading (6 node)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `96:550` | Frame panah topbar | FRAME | `(1425,48)` | 23×46 | hidden fill `#ffffff`; keluar root kanan **8 px**; child `96:551` VECTOR absolut `(1443.373,83.439)` 13.673×24.859; keluar frame **9.046 px** kanan / **14.298 px** bawah, keluar root **17.046 px** kanan |
| `96:552` | Instance ikon user topbar | INSTANCE | `(1084,33)` | 49×48 | hidden fill `#ffffff`; `qlementine-icons:user-16`; 2 vector internal `I96:552;14:14`, `I96:552;14:15` |
| `96:553` | Frame ikon topbar (lonceng) | FRAME | — | 40×40 | hidden fill `#ffffff`; 1 child `96:554` GROUP → 2 VECTOR `96:555`/`96:556` stroke `#465362` sw2 |
| — | Garis pemisah topbar | RECTANGLE | — | — | 1 divider topbar; ID/koordinat tidak dirinci pada ringkasan Tahap 1–4 |
| `96:558` | Frame lingkaran luar heading | FRAME | `(393,127)` | 99×99 | hidden fill `#ffffff`, r60; 1 child `96:523` RECTANGLE `(410,144)` 78×71, fill `#e5f4f1`, r99, opacity **0.99** |
| `96:559` | Frame panah heading | FRAME | `(473,153)` | 48×48 | hidden fill `#ffffff`; child `96:560` VECTOR `(481,163)` 32×28 stroke `#0c6b53` sw4; overflow kanan **29 px** terhadap frame luar `96:558` |

Teks topbar `96:548`/`96:549` dan teks heading `96:561` dirinci di §5.

### 4.3 Child Langsung Root Non-Teks — Export (3 node)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `136:586` | Background tombol Export | RECTANGLE | `(1109,377)` | 245×54 | radius 7, stroke `#0c6b53` sw2; geometris di dalam kartu guru `135:432`, tetapi child langsung root |
| `136:592` | Frame ikon Export | FRAME | — | 45×45 | hidden fill `#ffffff`; 2 VECTOR turunan |
| `136:588` | Teks `Export` | TEXT | `(1232,390)` | 94×28 | SemiBold 20, `#0c6b53`, `lineHeight: PIXELS 28`, `textAutoResize: HEIGHT` — rinci di §5 |

Tiga node Export (`136:586`, `136:588`, `136:592`) adalah child langsung root `96:512` dan seluruhnya berada secara geometris di dalam kartu guru (`425..1388 × 245..451`).

### 4.4 Node Internal Non-Teks — Kartu Guru `Group 5` (23 node)

| Tipe | Jumlah | Node ID / kelompok |
|---|---:|---|
| `RECTANGLE` | 1 | `135:432` — kartu `425..1388 × 245..451`, 963×206, fill `#ffffff`, r30, stroke `#dce2e7` sw1; DROP_SHADOW `#61b55c80`, radius 4, offset `(0,4)`, opacity 0.5 |
| `FRAME` | 7 | `135:434` `(448.547,296.762)` 105.909×105.909, hidden fill, 2 VECTOR; `136:459` `(592,306)` 23.599×23.599, hidden fill, 3 VECTOR; `135:442` `(594,335)` 19.256×19.256, hidden fill, 1 VECTOR; `135:438` `(591,363)` 21.396×21.396, hidden fill, 1 VECTOR; `135:448` `(593,388)` 17.117×17.117, hidden fill, 1 VECTOR; `135:450` `(593,413)` 18.186×18.186, hidden fill, 1 VECTOR; `135:436` 50.28×40.224, hidden fill, 1 VECTOR |
| `GROUP` | 2 | `135:443`, `135:451` |
| `VECTOR` | 13 | Termasuk `135:444` (opacity **0.2**), `135:445`/`135:446`/`135:447` (stroke `#465362` sw1.5), `135:452`/`135:453` (stroke `#465362` sw2); 13 VECTOR total, tidak seluruh ID dirinci pada ringkasan Tahap 1–4 |
| **Total** | **23** | |

Teks kartu guru `135:433` dirinci di §5.

### 4.5 Node Internal Non-Teks — Tabel & Pagination `Frame 5` (31 node)

| Tipe | Jumlah | Node ID / kelompok |
|---|---:|---|
| `RECTANGLE` | 27 | Kartu `136:467` `(425,474)` 963×525, fill `#ffffff`, r10, DROP_SHADOW `#61b55c80` radius 4 offset `(0,4)` opacity 0.5; header strip `136:499` 963×77, `#f1f7f5`, r10; strip kedua `136:500` 963×21, r0 (overlap `963×21 px = 20223 px2`); 6 divider `136:506`–`136:511`, 953×2, `#e9edf0`, r5, `x=430..1383`, `y=615..932`, pitch 63; 6 status pill `136:530`–`136:535`, r25 (5 `#e6f8ec` + 1 `#fee2e2`); 6 latar Detail `136:615`, `136:619`, `136:621`, `136:627`, `136:629`, `136:633`, r7, `#e5f4f1`; 6 kotak pagination `136:468`–`136:473`, 35×33, r2, stroke `#000000`, `x=774/816/858/900/942/984`, `y=946..979` (`136:468` dan `136:473` kosong) |
| `FRAME` | 2 | `136:495` `(799,981)` 18×36, hidden fill, 1 VECTOR `136:496` absolut `(813.379,1008.735)` 10.701×19.455; `136:497` `(994,945)` 18×36, hidden fill, 1 VECTOR `136:498` absolut `(1008.379,972.735)` 10.701×19.455 |
| `VECTOR` | 2 | `136:496`, `136:498` |
| **Total** | **31** | |

Teks `Frame 5` (39 teks) dirinci di §5. Catatan: `136:496`/`136:498` adalah VECTOR turunan frame panah `136:495`/`136:497`, bukan child langsung root.

**Rekap inventaris non-teks**: root 1 + child langsung non-teks 24 (sidebar 14 + topbar/divider/heading 6 + `Group 5` 1 + `Frame 5` 1 + Export 2) + internal non-teks 77 (sidebar 13 + topbar 6 + heading 2 + `Group 5` 23 + `Frame 5` 31 + Export 2) = **102 node**; ditambah 53 `TEXT` = **155 node**.

## 5. Tipografi dan Seluruh Teks (53 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 53 teks

- **Font family**: **Poppins** pada 52 teks; `135:433` tidak mengembalikan `fontName`.
- **Weight/style**: **43 SemiBold**, **5 Bold**, **4 Medium**, **1 tidak dikembalikan** (`135:433`).
- **Font size**: 15 (6), 16 (24), 18 (4), 19 (5), 20 (1), 21 (7), 24 (1), 25 (1); **tidak dikembalikan (4)**: `96:518`, `96:549`, `96:561`, `135:433`.
- **Line height**: `AUTO` untuk 51 teks; `PIXELS 28` untuk 1 teks (`136:588`); tidak dikembalikan untuk 1 teks (`135:433`).
- **Letter spacing**: `PERCENT 0` untuk seluruh 53 teks.
- **Text auto resize**: `HEIGHT` untuk 2 teks (`96:561`, `136:588`); `NONE` untuk 51 teks.
- **Text truncation**: `DISABLED`; `maxLines: null` untuk seluruh 53 teks.
- **Alignment**: `textAlignHorizontal` dan `textAlignVertical` tidak dikembalikan untuk seluruh 53 teks.
- **Fill teks**: `#182433` (26), `#0c6b53` (12), `#ffffff` (9), `#096147` (5), `#a51f23` (1); seluruh teks visible, opacity 1.
- **Bounding box** di bawah adalah text box/line box metadata, **bukan** batas glyph aktual.
- Total karakter seluruh teks: **582** termasuk 8 line break (574 tanpa line break).

### 5.2 Seluruh teks (koordinat absolut root)

**Sidebar (9 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 1 | `96:517` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (93,201); 246×52 | brand sidebar |
| 2 | `96:518` | `Admin`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#ffffff` | (109,254); 218×79 | akun sidebar; fontSize tidak dikembalikan |
| 3 | `96:524` | `Dashboard` | SemiBold 21; `#ffffff` | (108,346); 246×52 | menu |
| 4 | `96:531` | `Kelola User` | SemiBold 21; `#ffffff` | (110,422); 246×52 | menu |
| 5 | `96:532` | `Mata Pelajaran` | SemiBold 21; `#ffffff` | (112,491); 246×52 | menu |
| 6 | `96:533` | `Kelola kelas` | SemiBold 21; `#ffffff` | (108,562); 246×52 | menu; `k` huruf kecil; J.7 |
| 7 | `96:534` | `Kelola Jadwal` | SemiBold 21; `#ffffff` | (108,638); 246×52 | menu; box berakhir `y=690` |
| 8 | `96:535` | `Laporan` | SemiBold 21; `#ffffff` | (108,704); 246×52 | menu ter-highlight; T-01/T-07 |
| 9 | `96:536` | `Logout` | SemiBold 21; `#ffffff` | (110,773); 246×52 | menu; istilah Inggris |

**Topbar, heading, Export (4 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 10 | `96:548` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | dua spasi sebelum `2026`; J.1 |
| 11 | `96:549` | `Admin`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#182433` | (1152,26); 218×79 | akun topbar; fontSize tidak dikembalikan |
| 12 | `96:561` | `Absensi Guru`<br>`Kelola Absensi Guru TQA Darussalam` | SemiBold; size —; lh AUTO; `#182433` | (524,144); 557×71 | heading; `textAutoResize: HEIGHT`; fontSize tidak dikembalikan |
| 13 | `136:588` | `Export` | SemiBold 20; `#0c6b53` | (1232,390); 94×28 | label Export; `lineHeight: PIXELS 28`; `textAutoResize: HEIGHT`; J.7/J.8 |

**Kartu guru (1 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 14 | `135:433` | `Welly Zahra M, Kom`<br>`         2006177724682`<br>`         Senin`<br>`         Mutawassit A`<br>`         Tafsir`<br>`         14.00 - 15.00` | fontName/size/lineHeight —; `#182433` | (591,270); 286×143.056 | 6 baris; baris 2–6 diawali **9 spasi**; 117 karakter; J.3/J.4/J.7 |

**Header tabel (5 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 15 | `136:501` | `Pertemuan` | Bold 19; `#0c6b53` | (444,502); 120×52 | header kolom 1 |
| 16 | `136:502` | `Tanggal` | Bold 19; `#0c6b53` | (603,502); 145×52 | header kolom 2 |
| 17 | `136:503` | `Jam` | Bold 19; `#0c6b53` | (838,500); 120×52 | header kolom 3 |
| 18 | `136:504` | `Status` | Bold 19; `#0c6b53` | (1042,500); 120×52 | header kolom 4 |
| 19 | `136:505` | `Aksi` | Bold 19; `#0c6b53` | (1246,499); 120×52 | header kolom 5 |

**Nomor baris (6 teks, SemiBold 16 `#182433`, 24×34)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 20 | `136:512` | `1` | SemiBold 16; `#182433` | (486,569); 24×34 | nomor baris 1 |
| 21 | `136:513` | `2` | SemiBold 16; `#182433` | (485,639); 24×34 | nomor baris 2 |
| 22 | `136:514` | `3` | SemiBold 16; `#182433` | (485,698); 24×34 | nomor baris 3 |
| 23 | `136:515` | `4` | SemiBold 16; `#182433` | (485,766); 24×34 | nomor baris 4 |
| 24 | `136:516` | `5` | SemiBold 16; `#182433` | (485,822); 24×34 | nomor baris 5 |
| 25 | `136:517` | `6` | SemiBold 16; `#182433` | (485,888); 24×34 | nomor baris 6 |

**Tanggal (6 teks, semua `6 Okt 2026`, SemiBold 16 `#182433`, 179×34)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 26 | `136:518` | `6 Okt 2026` | SemiBold 16; `#182433` | (602,572); 179×34 | tanggal baris 1 |
| 27 | `136:523` | `6 Okt 2026` | SemiBold 16; `#182433` | (602,640); 179×34 | tanggal baris 2 |
| 28 | `136:522` | `6 Okt 2026` | SemiBold 16; `#182433` | (603,700); 179×34 | tanggal baris 3 |
| 29 | `136:519` | `6 Okt 2026` | SemiBold 16; `#182433` | (602,758); 179×34 | tanggal baris 4 |
| 30 | `136:521` | `6 Okt 2026` | SemiBold 16; `#182433` | (602,822); 179×34 | tanggal baris 5 |
| 31 | `136:520` | `6 Okt 2026` | SemiBold 16; `#182433` | (602,891); 179×34 | tanggal baris 6 |

**Jam (6 teks, semua `14.00 - 16.00`, SemiBold 16 `#182433`, 290×34)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 32 | `136:524` | `14.00 - 16.00` | SemiBold 16; `#182433` | (807,569); 290×34 | jam baris 1 |
| 33 | `136:529` | `14.00 - 16.00` | SemiBold 16; `#182433` | (807,631); 290×34 | jam baris 2 |
| 34 | `136:525` | `14.00 - 16.00` | SemiBold 16; `#182433` | (807,700); 290×34 | jam baris 3 |
| 35 | `136:528` | `14.00 - 16.00` | SemiBold 16; `#182433` | (807,761); 290×34 | jam baris 4 |
| 36 | `136:526` | `14.00 - 16.00` | SemiBold 16; `#182433` | (808,824); 290×34 | jam baris 5 |
| 37 | `136:527` | `14.00 - 16.00` | SemiBold 16; `#182433` | (808,888); 290×34 | jam baris 6 |

**Status (6 teks, SemiBold 16, 122×16)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 38 | `136:536` | `Hadir` | SemiBold 16; `#096147` | (1058,570); 122×16 | status baris 1 |
| 39 | `136:537` | `Hadir` | SemiBold 16; `#096147` | (1062,636); 122×16 | status baris 2 |
| 40 | `136:538` | `Hadir` | SemiBold 16; `#096147` | (1062,701); 122×16 | status baris 3 |
| 41 | `136:539` | `Hadir` | SemiBold 16; `#096147` | (1062,764); 122×16 | status baris 4 |
| 42 | `136:540` | `Hadir` | SemiBold 16; `#096147` | (1065,825); 122×16 | status baris 5 |
| 43 | `136:541` | `Tidak Hadir` | SemiBold 16; `#a51f23` | (1037,887); 122×16 | status baris 6 |

**Tombol Detail (6 teks, SemiBold 15 `#0c6b53`, 46×25)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 44 | `136:617` | `Detail` | SemiBold 15; `#0c6b53` | (1249,569); 46×25 | Detail baris 1 |
| 45 | `136:625` | `Detail` | SemiBold 15; `#0c6b53` | (1246,636); 46×25 | Detail baris 2 |
| 46 | `136:637` | `Detail` | SemiBold 15; `#0c6b53` | (1246,698); 46×25 | Detail baris 3 |
| 47 | `136:631` | `Detail` | SemiBold 15; `#0c6b53` | (1246,764); 46×25 | Detail baris 4 |
| 48 | `136:623` | `Detail` | SemiBold 15; `#0c6b53` | (1249,823); 46×25 | Detail baris 5 |
| 49 | `136:635` | `Detail` | SemiBold 15; `#0c6b53` | (1249,892); 46×25 | Detail baris 6 |

**Label pagination (4 teks, Medium 18 `#182433`, 28×23)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 50 | `136:560` | `1` | Medium 18; `#182433` | (820,951); 28×23 | label di kotak ke-2 (`x816..851`); kotak ke-1 `136:468` kosong |
| 51 | `136:557` | `2` | Medium 18; `#182433` | (862,951); 28×23 | label di kotak ke-3 (`x858..893`) |
| 52 | `136:559` | `...` | Medium 18; `#182433` | (904,946); 28×23 | label di kotak ke-4 (`x900..935`); y946, 5 px lebih naik dari label lain |
| 53 | `136:558` | `7` | Medium 18; `#182433` | (944,950); 28×23 | label di kotak ke-5 (`x942..977`); kotak ke-6 `136:473` kosong; J.6 |

### 5.3 Catatan tipografi dan copy (fakta metadata)

- Lima teks **Bold**: lima header kolom tabel (`136:501`–`136:505`).
- Empat teks **Medium**: empat label pagination (`136:560`, `136:557`, `136:559`, `136:558`).
- Satu teks tanpa `fontName`: `135:433` (teks kartu guru).
- Seluruh teks sidebar memakai `#ffffff`; brand `SemiBold 25`, tujuh label menu `SemiBold 21`.
- `textAutoResize`: `HEIGHT` 2 (`96:561`, `136:588`); `NONE` 51 (sisanya, lihat §10.2).
- `lineHeight`: `AUTO` 51; `PIXELS 28` hanya `136:588`; tidak dikembalikan hanya `135:433`.
- Anomali copy dan spasi:
  - `96:548`: `Kamis, 15 Oktober  2026` — dua spasi sebelum `2026` (J.1).
  - `96:533`: `Kelola kelas` — huruf `k` kecil (J.7).
  - `135:433`: baris 2–6 diawali **9 spasi**; NIP `2006177724682` 13 digit; nama `Welly Zahra M, Kom` (J.7).
  - `96:536`/`136:588`: `Logout`/`Export` — istilah Inggris di antara label Indonesia (J.7).
  - `136:501`–`136:505`: header kolom memakai teks Indonesia; tidak ada spasi awal/akhir/trailing pada teks tabel.
  - Seluruh 6 tanggal sama (`6 Okt 2026`), seluruh 6 jam sama (`14.00 - 16.00`), status 5 `Hadir` + 1 `Tidak Hadir`, 6 `Detail` (J.2–J.5).
  - Teks kartu guru memakai jam `14.00 - 15.00` dan hari `Senin`, berbeda dari tabel `14.00 - 16.00` dan topbar `Kamis` (J.3, J.4).
- Karena seluruh `textAlign*` tidak dikembalikan, kecukupan ruang dan posisi glyph aktual belum dapat dipastikan tanpa render.

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Jumlah entri fill | Penggunaan utama |
|---|---:|---|
| `#f9fafc` | 1 | background root |
| `#0c6b53` | 18 | sidebar `96:513`, stroke tombol Export `136:586` (sw2), stroke vector heading `96:560` (sw4), teks header/kolom & Detail, elemen hijau lain |
| `#2dd4c0` | 1 | highlight menu `Laporan` `96:683` |
| `#e5f4f1` | 9 | oval heading `96:523` (opacity 0.99), 6 latar Detail (`136:615`, `136:619`, `136:621`, `136:627`, `136:629`, `136:633`), dan 2 elemen lain |
| `#ffffff` **visible** | 31 | kartu guru `135:432`, kartu tabel `136:467`, 6 kotak pagination, teks sidebar, logo/vektor, isi ikon |
| `#ffffff` **hidden** | 24 | 22 FRAME + 2 INSTANCE dengan fill `#ffffff` `visible:false` (lihat §1, §8 T-15) |
| `#182433` | 26 | teks utama topbar, heading, kartu guru, tabel, pagination |
| `#e9edf0` | 6 | 6 divider tabel `136:506`–`136:511` |
| `#465362` | 5 | stroke ikon/vektor topbar dan ikon pendukung kartu guru |
| `#e6f8ec` | 5 | 5 status pill `Hadir` (`136:530`–`136:534`) |
| `#096147` | 5 | 5 teks status `Hadir` (`136:536`–`136:540`) |
| `#000000` | 5 | elemen/vektor hitam; ditambah stroke `#000000` sw1 pada 6 kotak pagination `136:468`–`136:473` |
| `#f1f7f5` | 2 | header strip `136:499` dan 1 elemen lain |
| `#dce2e7` | 1 | stroke kartu guru `135:432` sw1 |
| `#fee2e2` | 1 | status pill `Tidak Hadir` `136:535` |
| `#a51f23` | 1 | teks status `Tidak Hadir` `136:541` |
| `IMAGE` | 1 | `96:521` (logo image 98×63); isi tidak tersedia |
| `#61b55c80` | — | warna `DROP_SHADOW` (opacity 0.5) pada `135:432` dan `136:467` |

Catatan:
- Total entri fill yang tercatat: **142** (`#ffffff` 55 = 31 visible + 24 hidden, `#182433` 26, `#0c6b53` 18, `#e5f4f1` 9, `#e9edf0` 6, `#465362` 5, `#e6f8ec` 5, `#096147` 5, `#000000` 5, `#f1f7f5` 2, `#2dd4c0`/`#dce2e7`/`#fee2e2`/`#a51f23`/`#f9fafc`/`IMAGE` masing-masing 1).
- **24 hidden fill** seluruhnya `#ffffff`; ini status properti fill, bukan node `visible:false`.
- Tidak ada node `visible:false`; seluruh node visible true.
- Isi/hash `IMAGE` `96:521` tidak tersedia.

### 6.2 Stroke, radius, shadow, dan effects

- **18 node ber-stroke**:
  - `96:516`: stroke `#ffffff` sw2 (vector logo).
  - `96:520`: stroke `#ffffff` sw5 (hamburger).
  - `136:586`: stroke `#0c6b53` sw2 (tombol Export).
  - `96:560`: stroke `#0c6b53` sw4 (vector panah heading).
  - `135:432`: stroke `#dce2e7` sw1 (kartu guru).
  - `136:468`–`136:473`: stroke `#000000` sw1 (6 kotak pagination).
  - `96:555`, `96:556`, `135:452`, `135:453`: stroke `#465362` sw2.
  - `135:445`, `135:446`, `135:447`: stroke `#465362` sw1.5.
- **Radius**: **98 node** memiliki `cornerRadius`: `0` = 66; `2` = 6 (`136:468`–`136:473`); `5` = 8 (`96:513`, `96:683`, `136:506`–`136:511`); `7` = 7 (`136:586`, `136:615`, `136:619`, `136:621`, `136:627`, `136:629`, `136:633`); `10` = 2 (`136:467`, `136:499`); `25` = 6 (`136:530`–`136:535`); `30` = 1 (`135:432`); `60` = 1 (`96:558`); `99` = 1 (`96:523`). **57 node** tidak memiliki radius = seluruh 53 teks + 4 GROUP (`135:431`, `96:554`, `135:443`, `135:451`).
- **Shadow**: `DROP_SHADOW`, radius `4`, warna `#61b55c80`, opacity `0.5`, offset `(0,4)` pada **2 node**: kartu guru `135:432` dan kartu tabel `136:467`.
- **Opacity non-1**: oval heading `96:523` = **0.99**; vector `135:444` = **0.2**.
- **Effects lain**: tidak ada `BACKGROUND_BLUR` pada frame ini.
- Tidak ada `layoutMode`/Auto Layout, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

Kontras dihitung dari nilai HEX metadata, **bukan** hasil pengamatan render:

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | teks menu aktif `Laporan` `96:535` di highlight `96:683` — **gagal** ambang 3:1/4.5:1 |
| `#096147` / `#e6f8ec` | **6.76:1** | teks status `Hadir` di pill `#e6f8ec` |
| `#a51f23` / `#fee2e2` | **6.10:1** | teks status `Tidak Hadir` di pill `#fee2e2` |
| `#0c6b53` / `#e5f4f1` | **5.72:1** | teks `Detail` di latar `#e5f4f1` |
| `#0c6b53` / `#f1f7f5` | **5.97:1** | header kolom di atas header strip |
| `#ffffff` / `#0c6b53` | **6.47:1** | teks sidebar di atas hijau |
| `#182433` / `#ffffff` | **15.68:1** | teks utama di atas putih |
| `#182433` / `#f9fafc` | **15.02:1** | teks utama di root |
| `#465362` / `#ffffff` | **7.85:1** | vektor/ikon abu di area putih |
| `#000000` / `#ffffff` | **21.00:1** | stroke/elemen hitam di atas putih |

Hanya pasangan **putih di atas highlight `#2dd4c0`** yang gagal ambang kontras; pasangan teks utama, header tabel, status, tombol, dan vektor memenuhi ambang AA berdasarkan HEX metadata. Border kartu/divider bersifat dekoratif.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

Semua koordinat adalah koordinat root `1440×1024`; bounding box teks adalah line box metadata, bukan batas glyph.

### 7.1 Anchor utama dan jarak

| Elemen | Bounds |
|---|---|
| Root | `0..1440 × 0..1024` |
| Sidebar `96:513` | `-22..358 × -20..1090` |
| Highlight `96:683` | `-9..336 × 685..756` |
| Frame logo `96:515` | `24..93 × 111..180` (0 child) |
| Image logo `96:521` | `127..225 × 114..177` |
| Vector logo `96:516` | `146..203.5 × 127..184.5` |
| Tanggal `96:548` | `393..690 × 47..85` |
| Profil topbar `96:549` | `1152..1370 × 26..105` |
| Instance user topbar `96:552` | `1084..1133 × 33..81` |
| Arrow topbar frame `96:550` | `1425..1448 × 48..94` |
| Arrow topbar vector `96:551` | `1443.373..1457.046 × 83.439..108.298` |
| Heading outer frame `96:558` | `393..492 × 127..226` |
| Oval heading `96:523` | `410..488 × 144..215` |
| Frame panah heading `96:559` | `473..521 × 153..201` |
| Vector panah heading `96:560` | `481..513 × 163..191` |
| Heading text `96:561` | `524..1081 × 144..215` |
| Kartu guru `135:431`/`135:432` | `425..1388 × 245..451` |
| Ikon besar kartu guru `135:434` | `448.547..554.456 × 296.762..402.671` |
| Teks kartu guru `135:433` | `591..877 × 270..413.056` |
| Export background `136:586` | `1109..1354 × 377..431` |
| Export text `136:588` | `1232..1326 × 390..418` |
| `Frame 5` `136:466` | `425..1391 × 474..999` |
| Kartu tabel `136:467` | `425..1388 × 474..999` |
| Divider tabel `136:506`–`136:511` | `430..1383 × y=615..932` (pitch 63) |
| Kotak pagination `136:468`–`136:473` | `774..1019 × 946..979` |
| Arrow pagination kiri `136:495` | `799..817 × 981..1017` |
| Vector kiri `136:496` | `813.379..824.080 × 1008.735..1028.190` |
| Arrow pagination kanan `136:497` | `994..1012 × 945..981` |
| Vector kanan `136:498` | `1008.379..1019.080 × 972.735..992.190` |

### 7.2 Sidebar dan topbar

- **Sidebar**:
  - Background `96:513` keluar root kiri **22 px**, atas **20 px**, bawah **66 px**.
  - Highlight `96:683` keluar root kiri **9 px**.
  - Label aktif `Laporan` `96:535` (`108..354 × 704..756`) melewati kanan highlight (`336`) **18 px**; pusat y label **730** vs pusat highlight **720.5** (**+9.5 px**). Kotak label `Kelola Jadwal` `96:534` berakhir di `y=690`, sedangkan highlight mulai `y=685` → overlap vertikal **5 px**.
  - Label menu memakai x `108/110/112`; pitch vertikal `76/69/71/76/66/69 px`. Pusat x ikon `57–65.5` (rentang **8.5 px**); ukuran ikon **29–46 px**; ikon berada **9.5–13.5 px** di atas pusat teks. Satu ikon menu berupa vector bebas.
  - **Area logo**: frame `96:515` `(24,111)` 69×69, hidden fill, **0 child (kosong)**; image `96:521` `(127,114)` 98×63; vector `96:516` `(146,127)` 57.5×57.5 stroke `#ffffff` sw2. Jarak frame logo ke image **34 px**; vector overlap image **57.5×50 px = 2875 px2** dan turun **7.5 px** di bawah image (`y=184.5` vs `177`). `96:520` (40.5×31.5) adalah child hamburger `96:519`, bukan bagian logo.
- **Topbar**:
  - Pusat y: tanggal `96:548` **66**; ikon topbar `96:553` **58**; instance user `96:552` **57**; akun `96:549` **65.5**; panah `96:550` **71** → rentang **14 px**.
  - Frame panah `96:550` keluar root kanan **8 px**; vector `96:551` keluar frame kanan **9.046 px** dan bawah **14.298 px**, keluar root kanan **17.046 px**; seluruh bbox vector di `x>1440`.

### 7.3 Heading, Export, dan kartu guru

- **Heading**: outer frame `96:558` `393..492 × 127..226` (99×99, r60); oval `96:523` `410..488 × 144..215` (78×71, r99, opacity 0.99); frame panah `96:559` `473..521 × 153..201` (48×48) melewati kanan outer frame **29 px** (`521` vs `492`); vector `96:560` `481..513 × 163..191` berada di dalam frame panah; teks heading `96:561` mulai `x=524`, berjarak **32 px** dari outer frame dan **3 px** dari frame panah.
- **Export** (child langsung root, geometris di dalam kartu guru):
  - Background `136:586` `(1109,377)` 245×54, r7, stroke `#0c6b53` sw2; pusat `(1231.5,404)`.
  - Teks `136:588` pusat x `1279` → **+47.5 px** dari pusat background; ikon `136:592` pusat x `1186.5` → **−45 px**; padding kiri **55 px** / kanan **28 px**; gap **23 px**; pusat gabungan ikon+teks **+13.5 px** dari pusat background.
  - Tepi kanan Export berakhir di `1354`, kartu berakhir di `1388` → margin kanan **34 px**; tepi bawah Export `431`, kartu `451` → margin bawah **20 px**; tepi atas Export `377`, kartu `245` → jarak atas **132 px**. Jarak dari teks guru (`877`) ke Export (`1109`) = **232 px**.
- **Kartu guru `Group 5` `135:431`/`135:432`**:
  - Bounds `425..1388 × 245..451`, 963×206, radius 30, stroke `#dce2e7` sw1, shadow `#61b55c80`.
  - Ikon besar `135:434` (105.909×105.909) di `(448.547,296.762)`; teks `135:433` di `(591,270)` berakhir `y=413.056`; semua berada di dalam kartu.
  - Lima ikon pendukung berada di dalam kartu: `136:459` `(592,306)` 23.599×23.599; `135:442` `(594,335)` 19.256×19.256; `135:438` `(591,363)` 21.396×21.396; `135:448` `(593,388)` 17.117×17.117; `135:450` `(593,413)` 18.186×18.186. Pitch vertikal antarikón: **29/28/25/25 px**.

### 7.4 Tabel dan pagination

- **Container**: `Frame 5` `136:466` `425..1391 × 474..999` (966×525, `clipsContent:false`); kartu `136:467` `425..1388 × 474..999` (963×525) → `Frame 5` **3 px lebih lebar** di kanan.
- **Header ganda**: strip `136:499` 963×77 r10 dan strip `136:500` 963×21 r0 saling overlap **963×21 px = 20223 px2**.
- **Lima header kolom**: `136:501`–`136:505`; text box `120/145/120/120/120 × 52` berturut-turut; overflow bawah terhadap area header **3/3/1/1/0 px** (Pertemuan, Tanggal, Jam, Status, Aksi).
- **Divider**: 6 divider `136:506`–`136:511`, masing-masing 953×2 r5 `#e9edf0`, `x=430..1383` (di dalam kartu `425..1388`), `y=615..932`, pitch **63 px**.
- **Enam baris data**: status pill pitch **64/67/63/59/64 px** vs divider tetap 63 px. Box tanggal dan jam: tanggal 179×34, jam 290×34. Text box jam overlap dengan status pill **2890 px2** dan **2752 px2** (T-02).
- **Status**: teks status keluar kanan pill **24/28/28/28/31/3 px** (baris 1–6) dan pusat x bergeser **+35/+39/+39/+39/+42/+14 px**.
- **Tombol Detail**: teks `Detail` center x bergeser **0/+3 px**, center y **−0.5 s.d. +1.5 px**; tombol baris 6 bergeser **+3 px** di sumbu x.
- **Pagination**:
  - 6 kotak `35×33`, r2, stroke `#000000`, `x=774/816/858/900/942/984`, `y=946..979`; jarak horizontal teratur **42 px**.
  - Kotak pertama `136:468` (x774) dan kotak keenam `136:473` (x984) **kosong tanpa label**; label `1`, `2`, `...`, `7` masing-masing berada di kotak ke-2 hingga ke-5; label `...` `136:559` di `y=946` vs label lain `y=950/951` (**4–5 px** lebih naik).
  - Frame panah kiri `136:495` `(799,981)` 18×36 → menempel/keluar bawah kartu: frame berakhir `y=1017`, kartu `y=999` → **18 px di bawah kartu**; vector `136:496` `(813.379,1008.735)` 10.701×19.455 → keluar root bawah **4.19 px** (batas `1028.190` vs `1024`), keluar frame kanan **7.08 px** dan bawah **11.19 px**.
  - Frame panah kanan `136:497` `(994,945)` 18×36 → overlap kotak keenam (`984..1019 × 946..979`) **18×33 px**; vector `136:498` `(1008.379,972.735)` 10.701×19.455 → keluar frame kanan **7.08 px** dan bawah **11.19 px** (masih di dalam root, `y=992.190`).

### 7.5 Overlap, overflow, dan clipping

| Node | Fakta geometri |
|---|---|
| `96:513`, `96:683` | Sidebar keluar root 22/20/66; highlight keluar kiri 9; root clip `true` |
| `96:535` vs `96:683` | Label lewat kanan highlight 18 px; pusat y +9.5 px; highlight mulai 5 px di dalam box `96:534` `Kelola Jadwal` |
| `96:550`, `96:551` | Frame panah keluar root 8 px; vector keluar frame 9.046/14.298 px dan root 17.046 px |
| `96:521`, `96:516`, `96:515` | Frame logo 0 child; vector overlap image 57.5×50 px = 2875 px2 dan turun 7.5 px; frame logo 34 px dari image |
| `96:559` vs `96:558` | Frame panah melewati kanan outer frame 29 px; gap ke teks heading 3 px |
| `136:586`/`136:588`/`136:592` | Export child langsung root di dalam kartu guru; teks +47.5 px, ikon −45 px, gabungan +13.5 px |
| `136:466` vs `136:467` | `Frame 5` 966×525 vs kartu 963×525; lebih lebar 3 px di kanan |
| `136:499` vs `136:500` | Dua header strip overlap 963×21 px = 20223 px2 |
| `136:501`–`136:505` | Text box header overflow bawah 3/3/1/1/0 px |
| Teks jam vs status pill | Overlap bbox **2890 px2** dan **2752 px2** |
| `136:536`–`136:541` | Teks status keluar kanan pill 24/28/28/28/31/3 px; pusat x +35/+39/+39/+39/+42/+14 px |
| `136:468`, `136:473` | Kotak pagination pertama dan keenam kosong; hanya 4 label untuk 6 kotak |
| `136:495`/`136:496`, `136:497`/`136:498` | Panah kiri 18 px di bawah kartu; vector keluar root 4.19 px serta keluar frame 7.08/11.19 px; panah kanan overlap kotak keenam 18×33 px; vector keluar frame 7.08/11.19 px |

Overlap/overflow di atas adalah **geometri bounding box dan clipping metadata**, bukan bukti glyph atau aset sudah tampak bertabrakan/terpotong. Verifikasi render tetap diperlukan.

### 7.6 Alignment yang relatif baik

- Sisi kiri heading outer `96:558` dan tanggal topbar `96:548` sama-sama di `x=393`; jarak dari tepi kanan sidebar (`358`) ke tanggal **35 px**.
- Kartu guru `135:432` dan kartu tabel `136:467` sama-sama mulai di `x=425` (rata kiri); `Frame 5` hanya lebih lebar 3 px di kanan.
- Enam divider tabel konsisten: lebar 953 px, `x=430..1383`, pitch 63 px, seluruhnya di dalam kartu.
- Enam kotak pagination berukuran sama `35×33`, jarak horizontal teratur **42 px**.
- Root `clipsContent:true`; `Frame 5` `clipsContent:false`.
- Jarak vertikal yang terukur: teks heading `96:561` ke kartu guru **30 px** (`215`→`245`), kartu guru ke `Frame 5` **23 px** (`451`→`474`), `Frame 5` ke tepi bawah root **25 px** (`999`→`1024`).

## 8. Temuan Terkonfirmasi dari Metadata (22 Temuan) (G)

Seluruh overlap/overflow di bawah adalah **geometri bounding box dari metadata**, bukan bukti glyph bertabrakan atau tampilan terpotong. Verifikasi render diperlukan sebelum menyatakan dampak visual. Total temuan metadata **Desktop - 18 = 22** (`T-01`–`T-22`); setiap temuan memiliki padanan potensi visual `V-01`–`V-22` di §9.1.

- **8 dari 10 pola sistemik** yang tercatat di `point.md` dikonfirmasi ada pada frame ini: panah topbar (`T-04`), highlight menu 1.86:1 (`T-01`), sidebar/highlight keluar root (`T-06`), ikon sidebar tidak seragam (`T-14`), hidden fill putih (`T-15`), topbar tidak sejajar (`T-13`), vector panah melewati frame (`T-05` + bagian pagination `T-03`), serta pagination dengan kotak kosong/meleset (`T-03`).
- **2 pola sistemik tidak ada**: (6) logo image + frame overlap pola 69×57 — `T-16` adalah temuan khusus area logo (frame kosong `96:515` + vector `96:516` overlap image `96:521` 57.5×50 px = 2875 px2, bukan overlap frame-image 69×57); dan (9) divider tabel keluar kartu — seluruh 6 divider berada di dalam kartu (`x=430..1383` di kartu `425..1388`).
- Prioritas setelah koreksi Tahap 4: **P1 = 2** (`T-01`, `T-03`); **P2 = 9** (`T-02`, `T-04`–`T-11`); **P3 = 11** (`T-12`–`T-22`); total **22**.
- `T-22` berprioritas **P3** dan murni temuan geometri; tanpa data alignment, perbedaan pusat bbox header vs data belum tentu membuat teks tampak tidak sejajar — header dapat saja memang dirancang left-aligned.

| ID | Prioritas | Temuan terkonfirmasi | Bukti Node ID dan angka | Dampak / alasan prioritas |
|---|---|---|---|---|
| **T-01** | **P1** | Menu aktif `Laporan` memakai putih di atas highlight teal, kontras 1.86:1. *(pola sistemik)* | Highlight `96:683` fill `#2dd4c0`, bbox `-9..336 × 685..756`; label `96:535` fill `#ffffff` di area highlight. Kontras putih/`#2dd4c0` = **1.86:1** (gagal 3:1/4.5:1). | Teks/ikon aktif berpotensi sulit dibaca; gagal ambang kontras; P1 karena menu aktif utama. |
| **T-02** | **P2** | Text box kolom `Jam` overlap dengan status pill. | Text box jam 290×34 (`136:524`, `136:529`, `136:525`, `136:528`, `136:526`, `136:527`) overlap dengan pill status pada **2890 px2** dan **2752 px2**. | Text box metadata beririsan; glyph belum tentu bertabrakan; P2 karena berulang di area data. |
| **T-03** | **P1** | Pagination memiliki kotak kosong, label tidak sejajar, dan panah/vector keluar root/kartu. *(pola sistemik)* | 6 kotak `35×33` di `x=774/816/858/900/942/984`, `y=946..979`, r2 stroke `#000000`; `136:468` (kotak 1) dan `136:473` (kotak 6) **kosong**; hanya 4 label (`1`, `2`, `...`, `7`) di kotak 2–5; label `...` `136:559` `y=946` vs `y=950/951` lain. Panah kiri `136:495` `(799,981)` 18×36 berakhir `y=1017`, **18 px di bawah kartu** (`y=999`); vector `136:496` `(813.379,1008.735)` keluar root bawah **4.19 px** dan frame **7.08/11.19 px**. Panah kanan `136:497` `(994,945)` overlap kotak 6 **18×33 px**; vector `136:498` keluar frame **7.08/11.19 px**. | Kontrol navigasi tabel tampak kosong/tidak sejajar dan panah berpotensi terpotong; P1 karena pagination adalah kontrol navigasi utama tabel. |
| **T-04** | **P2** | Panah topbar keluar dari frame dan root, sehingga ter-clip. *(pola sistemik; vector overshoot identik)* | Frame `96:550` `1425..1448 × 48..94` keluar root kanan **8 px**; vector `96:551` absolut `1443.373..1457.046 × 83.439..108.298` 13.673×24.859 keluar frame **9.046 px** kanan / **14.298 px** bawah dan root **17.046 px** kanan. | Panah berpotensi tidak terlihat/terpotong; P2 karena offset kecil namun mengenai clipping ganda. |
| **T-05** | **P2** | Vector panah melewati frame induk dengan selisih identik. *(pola sistemik)* | Panah 23×46 topbar `96:551` vs frame `96:550`: **9.046 px kanan / 14.298 px bawah**. Panah pagination 18×36: `136:496` vs `136:495` dan `136:498` vs `136:497`: **7.08 px kanan / 11.19 px bawah**. | Vector berpotensi ter-clip; P2 karena berulang pada topbar dan pagination. |
| **T-06** | **P2** | Sidebar dan highlight keluar dari root. *(pola sistemik)* | Background `96:513` `-22..358 × -20..1090` → keluar kiri **22 px**, atas **20 px**, bawah **66 px**. Highlight `96:683` `-9..336 × 685..756` → keluar kiri **9 px**. Root `clipsContent:true`. | Tepi sidebar/highlight ter-clip; P2 karena area yang keluar adalah bleed dekoratif dan belum tentu mengurangi informasi. |
| **T-07** | **P2** | Label menu aktif melewati highlight dan tidak sepusat vertikal. | Label `96:535` `108..354 × 704..756` melewati kanan highlight `96:683` (`336`) **18 px**; pusat y label `730` vs highlight `720.5` → **+9.5 px**. Highlight mulai `y=685`, menimpa box `96:534` `Kelola Jadwal` (`638..690`) **5 px**. | Highlight berpotensi tampak tidak melingkupi label; P2 karena terjadi pada menu aktif utama. |
| **T-08** | **P2** | Frame panah heading melewati outer frame 29 px. | Outer `96:558` `393..492 × 127..226`; frame panah `96:559` `(473,153)` 48×48 → kanan `521`, melewati outer **29 px**; vector `96:560` di dalam frame panah; teks heading `96:561` mulai `x=524`, gap **3 px** dari frame panah. | Komposisi ikon heading berpotensi menonjol/menumpuk; P2 karena area heading terlihat jelas. |
| **T-09** | **P2** | Komposisi ikon/teks tombol Export tidak seimbang dan letaknya sebagai child root di dalam kartu. | `136:586` `(1109,377)` 245×54 center `1231.5`; teks `136:588` center `1279` (**+47.5 px**); ikon `136:592` center `1186.5` (**−45 px**); padding kiri 55/kanan 28 px; gap 23 px; pusat gabungan **+13.5 px**. Tiga node Export adalah child langsung root `96:512`, bukan child `Group 5`. | Tombol berpotensi tampak tidak seimbang; struktur root juga berisiko saat kartu dipindah/di-resize; P2. |
| **T-10** | **P2** | Text box status keluar kanan pill dan tidak sepusat. | Status `136:536`–`136:541` keluar kanan pill **24/28/28/28/31/3 px**; pusat x bergeser **+35/+39/+39/+39/+42/+14 px**. | Label status berpotensi terpotong/tidak rapi; P2 karena berulang di seluruh baris status. |
| **T-11** | **P2** | Pitch baris/pill status tidak konsisten terhadap divider dan tombol baris 6 bergeser. | Pitch status pill **64/67/63/59/64 px** vs divider tetap **63 px**; tombol Detail baris 6 bergeser **+3 px** di sumbu x. | Baris berpotensi tampak tidak sejajar; P2 karena terjadi di seluruh tabel. |
| **T-12** | **P3** | Indentasi ikon menu berisiko sulit diimplementasikan konsisten. *(risiko implementasi)* | Pusat x ikon `57–65.5` (rentang 8.5 px); ukuran ikon 29–46 px; ikon 9.5–13.5 px di atas pusat teks; tidak ada Auto Layout/constraints yang dikembalikan. | Risiko implementasi CSS/layout, bukan temuan visual langsung; P3. |
| **T-13** | **P3** | Sebaran vertikal topbar tidak seragam. *(pola sistemik)* | Pusat y: tanggal `96:548` **66**; ikon topbar `96:553` **58**; instance user `96:552` **57**; akun `96:549` **65.5**; panah `96:550` **71**. Rentang **14 px**. | Topbar tampak tidak sejajar vertikal; P3 karena tidak mengubah isi. |
| **T-14** | **P3** | Ikon dan label menu sidebar tidak membentuk satu kolom/ritme seragam. *(pola sistemik)* | Label menu x `108/110/112`; pitch vertikal `76/69/71/76/66/69 px`; ukuran frame ikon **46/41/36/36/29/37 px** dengan jumlah child 4/1/1/1/1/2, ditambah 1 vector ikon bebas; pusat x ikon `57–65.5`. | Sidebar tampak kurang rapi; P3 karena selisih visual kecil. |
| **T-15** | **P3** | 24 hidden fill `#ffffff` pada wrapper/instance ikon. *(pola sistemik)* | **24 node** memiliki fill `#ffffff` `visible:false`: 22 FRAME (`96:515`, `96:519`, `96:525`, `96:537`, `96:539`, `96:541`, `96:543`, `96:545`, `96:550`, `96:553`, `96:558`, `96:559`, `96:592`, `135:434`, `135:436`, `135:438`, `135:442`, `135:448`, `135:450`, `136:459`, `136:495`, `136:497`) + 2 INSTANCE (`96:514`, `96:552`). Tidak ada node `visible:false`. | Berpotensi menjadi kotak putih saat render/ekspor; kebersihan metadata perlu diverifikasi; P3. |
| **T-16** | **P3** | Area logo memiliki frame kosong dan vector yang overlap dengan image. *(temuan khusus area logo; bukan pola 69×57)* | Frame `96:515` `(24,111)` 69×69, hidden fill, **0 child**; image `96:521` `(127,114)` 98×63 fill `IMAGE`; vector `96:516` `(146,127)` 57.5×57.5 stroke `#ffffff` sw2 overlap image **57.5×50 px = 2875 px2** dan turun **7.5 px** di bawah image. Frame berjarak 34 px dari image. | Berpotensi logo tampak ganda/bergeser atau frame kosong tidak terlihat; P3 karena area logo dekoratif dan isi image belum diketahui. |
| **T-17** | **P3** | `Frame 5` 3 px lebih lebar dari kartu di dalamnya. | `Frame 5` `136:466` 966×525 (`425..1391`) vs kartu `136:467` 963×525 (`425..1388`) → selisih kanan **3 px**. | Selisih kecil pada bounds container; P3. |
| **T-18** | **P3** | Header ganda overlap dan text box header kolom overflow ke bawah. | `136:499` 963×77 r10 dan `136:500` 963×21 r0 overlap **963×21 px = 20223 px2**. Text box `136:501`–`136:505` overflow bawah **3/3/1/1/0 px**. | Header berpotensi tampak dobel/beririsan; P3 karena lapisan strip 21 px dan glyph kemungkinan tidak meluber. |
| **T-19** | **P3** | Metadata tipografi tidak lengkap/tidak seragam. | `fontSize` tidak dikembalikan untuk `96:518`, `96:549`, `96:561`, `135:433` (4 teks); `fontName` dan `lineHeight` tidak dikembalikan untuk `135:433`; `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan untuk seluruh **53 teks**. `lineHeight`: AUTO 51, PIXELS 28 1 (`136:588`), null 1 (`135:433`). `textAutoResize`: `HEIGHT` 2 (`96:561`, `136:588`) vs `NONE` 51. | Menghambat verifikasi paritas tipografi dan alignment; P3 karena bukan temuan visual langsung. |
| **T-20** | **P3** | Skala radius/styling tidak seragam antar komponen. | Radius: `0` (66), `2` (6 kotak pagination `136:468`–`136:473`, stroke `#000000`), `5` (sidebar/highlight `96:513`/`96:683` + 6 divider), `7` (Export `136:586` + 6 latar Detail), `10` (kartu `136:467`, header `136:499`), `25` (6 status pill `136:530`–`136:535`), `30` (kartu guru `135:432`), `60` (`96:558`), `99` (`96:523`). Opacity non-1: `96:523` 0.99, `135:444` 0.2. | Ketidakkonsistenan gaya kecil; P3. |
| **T-21** | **P3** | Pitch dan ukuran ikon pendukung kartu guru tidak seragam. | 5 ikon pendukung: `136:459` `(592,306)` 23.599×23.599; `135:442` `(594,335)` 19.256×19.256; `135:438` `(591,363)` 21.396×21.396; `135:448` `(593,388)` 17.117×17.117; `135:450` `(593,413)` 18.186×18.186. Pitch y **29/28/25/25 px**; x `591–594`. Seluruhnya di dalam kartu. | Ikon pendukung berpotensi tampak tidak sejajar; P3 karena area informasi dekoratif. |
| **T-22** | **P3** | Perbedaan pusat geometri bbox antara header kolom dan data — **hanya geometri**. | Pusat bbox header: `Pertemuan` `136:501` x504, `Tanggal` `136:502` x675.5, `Jam` `136:503` x898, `Status` `136:504` x1102, `Aksi` `136:505` x1306. Pusat bbox data: nomor `x≈498`, tanggal `x≈691.5–692.5`, jam `x≈952–953`, status `x≈1098–1126`, Detail `x≈1269–1272`. **`textAlignHorizontal`/`textAlignVertical` tidak tersedia untuk 53 teks**, sehingga belum dapat dipastikan teks benar-benar tidak sejajar; **header dapat saja memang dirancang left-aligned**. | Murni geometri text box, bukan bukti ketidaksejajaran glyph; P3. |

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (22 Potensi) (H)

> Seluruh butir di bawah ini adalah potensi berdasarkan metadata/geometri bounding box, **bukan** hasil inspeksi render visual. Bounding box teks adalah line box, bukan batas glyph; overflow geometri tidak otomatis membuktikan teks/glyph terpotong atau bertabrakan. Semua **22 potensi** berstatus **belum diverifikasi render**.

| ID | Padanan | Prioritas | Potensi masalah visual | Bukti/rujukan | Belum terverifikasi karena |
|---|---|---|---|---|---|
| **V-01** | T-01 | **P1** | Label/ikon `Laporan` pada highlight teal tampak pudar. | Putih/`#2dd4c0` = **1.86:1**; highlight `96:683`, label `96:535`. | Render aktual dan posisi glyph belum diperiksa. |
| **V-02** | T-02 | **P2** | Kolom `Jam` tampak beririsan dengan pill status. | Overlap bbox **2890 px2** dan **2752 px2** antara text box jam 290×34 dan pill status. | Bbox bukan batas glyph; render belum diperiksa. |
| **V-03** | T-03 | **P1** | Pagination tampak kosong/tidak lengkap, label tidak sejajar, dan panah terpotong. **Hipotesis:** kotak pertama dan keenam yang kosong mungkin dimaksudkan sebagai placeholder tombol prev/next — **masih hipotesis**, belum dapat dipastikan dari metadata. | Kotak `136:468`/`136:473` kosong; 4 label untuk 6 kotak; label `...` 4–5 px naik; panah kiri 18 px di bawah kartu; vector keluar root 4.19 px / frame 7.08–11.19 px; panah kanan overlap kotak 6 18×33 px. | Render kontrol pagination, ikon di dalam kotak, dan glyph belum diperiksa. |
| **V-04** | T-04 | **P2** | Panah topbar tampak terpotong/hilang karena frame dan vector keluar root/frame induk. | `96:550` keluar root 8 px; `96:551` keluar frame 9.046/14.298 px dan root 17.046 px; clip true. | Render clipping/piksel belum diperiksa. |
| **V-05** | T-05 | **P2** | Vector panah tampak keluar/terpotong pada topbar dan pagination. | Overshoot frame identik: 9.046/14.298 px (23×46, `96:551`) dan 7.08/11.19 px (18×36, `136:496`/`136:498`). | Render clipping vector belum diperiksa. |
| **V-06** | T-06 | **P2** | Tepi kiri sidebar/highlight terpotong oleh root. | `96:513` keluar 22/20/66 px; `96:683` keluar 9 px; root clip true. | Bleed mungkin disengaja; render belum dilihat. |
| **V-07** | T-07 | **P2** | Highlight tidak melingkupi label `Laporan` dengan pas; label tampak bergeser kanan/bawah. | Label lewat kanan highlight 18 px; pusat y +9.5 px; highlight menimpa box `Kelola Jadwal` 5 px. | Posisi glyph dan render highlight belum diperiksa. |
| **V-08** | T-08 | **P2** | Frame panah heading tampak menonjol/menumpuk lingkaran heading. | Frame `96:559` melewati kanan outer `96:558` 29 px; gap ke teks heading 3 px. | Render komposisi/ikon belum diperiksa. |
| **V-09** | T-09 | **P2** | Ikon dan teks `Export` tampak tidak seimbang; posisi sebagai child root di dalam kartu berisiko saat layout berubah. | Teks +47.5 px x, ikon −45 px x, pusat gabungan +13.5 px; padding 55/28, gap 23; `136:586`/`136:588`/`136:592` child langsung root. | Keseimbangan optis, render tombol, dan perilaku layout belum diperiksa. |
| **V-10** | T-10 | **P2** | Teks status tampak keluar dari pill status. | Overflow kanan 24/28/28/28/31/3 px; pusat x +35/+39/+39/+39/+42/+14 px. | Render glyph di dalam pill belum diperiksa. |
| **V-11** | T-11 | **P2** | Baris tabel tampak tidak sejajar karena pitch pill tidak seragam dan tombol baris 6 bergeser. | Pitch pill 64/67/63/59/64 px vs divider 63 px; tombol baris 6 +3 px x. | Render baris dan posisi glyph belum diperiksa. |
| **V-12** | T-12 | **P3** | Indentasi ikon menu berisiko sulit direplikasi konsisten di implementasi. | Pusat ikon x 57–65.5 (rentang 8.5 px); ukuran 29–46 px; ikon 9.5–13.5 px di atas pusat teks; tanpa Auto Layout/constraints. | Bukan temuan visual langsung; kesesuaian optis dan implementasi belum diuji. |
| **V-13** | T-13 | **P3** | Item topbar tampak tidak sejajar vertikal; panah paling rendah. | Pusat y 57–71, rentang 14 px. | Persepsi optis dan render aktual belum diperiksa. |
| **V-14** | T-14 | **P3** | Label/ikon sidebar tampak tidak membentuk satu kolom atau ritme yang seragam. | x label 108/110/112; pitch 66–76 px; ukuran ikon 46/41/36/36/29/37 px; 1 vektor bebas; pusat x 57–65.5. | Kesejajaran optis dan glyph aktual belum diperiksa. |
| **V-15** | T-15 | **P3** | 24 hidden fill putih berpotensi menjadi kotak putih saat render/ekspor. | 24 node fill `#ffffff` `visible:false` (22 FRAME + 2 INSTANCE). | Perilaku renderer terhadap fill `visible:false` belum diuji. |
| **V-16** | T-16 | **P3** | Logo dapat tampak ganda/bergeser; frame logo kosong tidak terlihat tetapi meninggalkan area 69×69. | Frame `96:515` 0 child; vector `96:516` overlap image `96:521` 57.5×50 px = **2875 px2** dan turun 7.5 px; frame 34 px dari image. | Isi `IMAGE` dan komposisi logo aktual belum dapat dipastikan. |
| **V-17** | T-17 | **P3** | `Frame 5` tampak 3 px lebih lebar dari kartu di kanannya. | `136:466` 966 px vs `136:467` 963 px; selisih kanan 3 px. | Selisih kecil; render batas container belum diperiksa. |
| **V-18** | T-18 | **P3** | Header tabel tampak ganda/berlapis dan teks header berpotensi meluber ke bawah. | Strip `136:499`/`136:500` overlap 963×21 px = **20223 px2**; text box header overflow bawah 3/3/1/1/0 px. | Render lapisan strip dan glyph header belum diperiksa. |
| **V-19** | T-19 | **P3** | Paritas tipografi dan alignment sulit diverifikasi; beberapa teks tanpa metadata font/alignment. | fontSize hilang 4 teks; fontName+lineHeight hilang `135:433`; alignment 53 teks tidak dikembalikan; lineHeight AUTO 51/PIXELS 28 1/null 1; textAutoResize HEIGHT 2/NONE 51. | Font metrics, glyph bounds, dan render belum tersedia. |
| **V-20** | T-20 | **P3** | Radius dan gaya komponen tampak tidak seragam antar elemen UI. | Radius 0/2/5/7/10/25/30/60/99; kotak pagination r2 stroke `#000000`; pill status r25; latar Detail r7; kartu r10; kartu guru r30; opacity `96:523` 0.99 dan `135:444` 0.2. | Persepsi visual dan render komponen belum diperiksa. |
| **V-21** | T-21 | **P3** | Ikon pendukung kartu guru tampak tidak sejajar karena pitch dan ukuran bervariasi. | Pitch y 29/28/25/25 px; x 591–594; ukuran 23.599/19.256/21.396/17.117/18.186 px. | Render ikon kartu guru belum diperiksa. |
| **V-22** | T-22 | **P3** | Perbedaan pusat geometri bbox header dan data **hanya potensi geometri**; belum tentu tampak tidak sejajar. | Pusat bbox header vs data berbeda (mis. `Jam` 898 vs 952–953; `Aksi` 1306 vs 1269–1272). **`textAlignHorizontal`/`textAlignVertical` tidak tersedia untuk 53 teks**, sehingga alignment teks tidak dapat diverifikasi; **header dapat saja memang dirancang left-aligned**. | Render glyph dan properti alignment teks tidak tersedia; tidak ada bukti visual ketidaksejajaran. |

### 9.2 Perlu Konfirmasi Konten (10 Butir: J.1–J.10) (J)

#### J.1 Tanggal dan hari

- Teks tanggal topbar `96:548` berisi `Kamis, 15 Oktober  2026` dengan **dua spasi** antara `Oktober` dan `2026`.
- Berdasarkan kalender 2026, **15 Oktober 2026 jatuh pada hari Kamis**, jadi nama hari pada topbar cocok dengan tanggalnya.
- Tanggal tabel `6 Okt 2026` jatuh pada hari **Selasa**; topbar (`15 Oktober 2026`) dan tabel (`6 Oktober 2026`) berbeda **9 hari**.
- Konfirmasi: apakah spasi ganda disengaja, apakah tanggal harus statis atau mengikuti tanggal aktual, dan mengapa tanggal topbar berbeda 9 hari dari tanggal tabel.

#### J.2 Duplikasi data

- Teks akun `Admin` / `wellyzahra@gmail.com` identik di sidebar `96:518` dan topbar `96:549`.
- Keenam tanggal tabel identik: `6 Okt 2026` (`136:518`, `136:523`, `136:522`, `136:519`, `136:521`, `136:520`).
- Keenam jam tabel identik: `14.00 - 16.00` (`136:524`, `136:529`, `136:525`, `136:528`, `136:526`, `136:527`).
- Status: **5 `Hadir`** + **1 `Tidak Hadir`**.
- Teks `Detail` muncul **6 kali** (satu per baris).
- Label pagination hanya `1`, `2`, `...`, `7`.
- Konfirmasi apakah data ini dummy dan apakah duplikasi tanggal/jam/akun disengaja.

#### J.3 Jam kartu guru vs tabel

- Teks kartu guru `135:433` menulis jam **`14.00 - 15.00`**.
- Seluruh enam baris tabel menulis jam **`14.00 - 16.00`**.
- Konfirmasi jam mana yang benar dan apakah perbedaan ini disengaja (mis. jam mengajar vs jam pertemuan).

#### J.4 Hari kartu guru vs topbar/tabel

- Teks kartu guru `135:433` menulis hari **`Senin`**.
- Topbar menulis `Kamis, 15 Oktober 2026`; tanggal tabel `6 Okt 2026` adalah hari **Selasa**.
- Konfirmasi hari yang benar untuk guru/pertemuan tersebut dan sumber data masing-masing.

#### J.5 Distribusi status

- Dari 6 baris, **5 `Hadir`** (`136:536`–`136:540`) dan **1 `Tidak Hadir`** (`136:541`, baris 6).
- Konfirmasi apakah distribusi ini data dummy/contoh, apakah status lain (Izin/Sakit/Alpha) tidak dipakai pada halaman guru, dan apakah baris 6 sengaja satu-satunya yang tidak hadir.

#### J.6 Pagination vs jumlah data

- Terdapat **6 kotak** pagination (`35×33`) tetapi label hanya **4** (`1`, `2`, `...`, `7`) yang ditempatkan di kotak ke-2 hingga ke-5; kotak pertama (`136:468`) dan keenam (`136:473`) **kosong**.
- Label `7` menyiratkan 7 halaman, sedangkan tabel hanya menampilkan **6 baris data**.
- Seluruh label memakai gaya identik (Medium 18 `#182433`); **tidak ada state halaman aktif**. Hipotesis kotak kosong sebagai placeholder prev/next belum terkonfirmasi.
- Konfirmasi jumlah halaman, jumlah baris per halaman, perilaku panah/prev-next, dan apakah kotak kosong memang untuk placeholder.

#### J.7 Copy dan spasi

- Tanggal topbar `96:548`: `Kamis, 15 Oktober  2026` — **dua spasi** sebelum `2026`.
- Menu `96:533`: `Kelola kelas` — huruf `k` kecil.
- Kartu guru `135:433`: `Welly Zahra M, Kom`; NIP `2006177724682` (13 digit); baris 2–6 diawali **9 spasi**.
- Istilah Inggris: `Export` (`136:588`) dan `Logout` (`96:536`) di antara label Indonesia.
- Tidak ditemukan spasi awal/akhir/trailing pada teks lain; hanya `96:548` yang memiliki spasi ganda dan `135:433` yang memiliki indentasi spasi.
- Konfirmasi apakah copy, gelar, format NIP, indentasi, dan istilah Inggris sudah final.

#### J.8 Posisi dan struktur tombol Export

- Tiga node Export (`136:586` background, `136:588` teks, `136:592` ikon) adalah **child langsung root** `96:512`, tetapi secara geometris berada **di dalam kartu guru** (`425..1388 × 245..451`).
- Margin Export terhadap kartu: kanan **34 px**, bawah **20 px**, atas **132 px**; jarak dari teks guru (`x` berakhir `877`) ke Export (`x` mulai `1109`) = **232 px**.
- Konfirmasi apakah Export memang milik kartu guru (dan sebaiknya dipindah ke dalam `Group 5`) atau tombol halaman yang berdiri sendiri.

#### J.9 State UI dan relasi halaman

- Yang tersedia hanya **state statis default**: highlight sidebar pada menu `Laporan` (`96:683`/`96:535`), sedangkan heading halaman adalah `Absensi Guru` — bukan menu bernama `Absensi Guru`.
- Tidak ditemukan style halaman aktif pada pagination, state hover/focus/loading/empty, modal, dropdown terbuka, atau node `visible:false`.
- Tombol `Export` (`136:586`) memiliki stroke `#0c6b53` sw2, sedangkan latar `Detail` (`136:615` dkk.) tidak tercatat ber-stroke.
- **Relasi halaman**: `Desktop - 18` adalah halaman baru **Absensi Guru** yang berdiri sendiri; **bukan** kembaran struktur `Desktop - 17` (37 vs 91 child langsung; tanpa filter/search). Satu-satunya pasangan kembar yang tercatat adalah **Desktop - 16 & Desktop - 17**. Hubungan dengan kartu `ABSENSI GURU` di hub Laporan **Desktop - 14** masih **hipotesis** karena data prototype/reactions tidak tersedia.
- Konfirmasi apakah highlight `Laporan` disengaja, apakah tautan dari hub Laporan `Desktop - 14` benar menuju frame ini, dan state UI apa yang perlu dirancang untuk `Export`, `Detail`, serta pagination.

#### J.10 Ruang kosong

- Jarak tanggal ke ikon lonceng topbar: **320 px**.
- Jarak teks guru ke tombol Export: **232 px**.
- Jarak teks heading ke kartu guru: **30 px** (`215`→`245`).
- Jarak kartu guru ke `Frame 5`: **23 px** (`451`→`474`).
- Jarak sidebar ke tanggal: **35 px** (`358`→`393`).
- Jarak baris terakhir ke tepi bawah kartu tabel: **79 px**.
- Jarak `Frame 5` ke tepi bawah root: **25 px** (`999`→`1024`).
- Kotak pagination pertama (`136:468`) dan keenam (`136:473`) kosong; area tersebut perlu dikonfirmasi apakah akan diisi panah atau dibiarkan.

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

### 10.1 Kendala pembacaan FigCraft

- **0 node unik gagal final**: seluruh **155 node** berhasil dibaca dan dihitung.
- Pembacaan per node melalui `nodes(method: "get")`; 4 pembacaan vector turunan instance (`I96:514;14:14`, `I96:514;14:15`, `I96:552;14:14`, `I96:552;14:15`) sempat timeout/error dan dipulihkan dari metadata induk `96:514`/`96:552`.
- `96:512` dan `136:466` mengembalikan status `_degraded` karena jumlah child banyak; data tetap diperoleh.
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel yang dilakukan; seluruh kesimpulan visual masih berupa potensi berdasarkan metadata.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, anti-aliasing, clipping piksel, posisi glyph, ketebalan shadow, dan hasil blend opacity belum diperiksa.
2. **Text alignment dan glyph**: `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan untuk seluruh **53 TEXT**; batas glyph, font metrics, actual text width, dan line-break aktual tidak tersedia.
3. **Metadata font tidak lengkap**: `fontSize` tidak dikembalikan untuk `96:518`, `96:549`, `96:561`, `135:433`; `fontName` dan `lineHeight` tidak dikembalikan untuk `135:433`.
4. **`textAutoResize` — rincian 53 teks**:
   - **`HEIGHT` = 2 ID**: `96:561`, `136:588`.
   - **`NONE` = 51 ID**:
     - Sidebar (9): `96:517`, `96:518`, `96:524`, `96:531`, `96:532`, `96:533`, `96:534`, `96:535`, `96:536`.
     - Topbar (2): `96:548`, `96:549`.
     - Kartu guru (1): `135:433`.
     - Header tabel (5): `136:501`–`136:505`.
     - Nomor baris (6): `136:512`–`136:517`.
     - Tanggal (6): `136:518`–`136:523`.
     - Jam (6): `136:524`–`136:529`.
     - Status (6): `136:536`–`136:541`.
     - Label pagination (4): `136:557`–`136:560`.
     - Tombol Detail (6): `136:617`, `136:623`, `136:625`, `136:631`, `136:635`, `136:637`.
   - Jumlah: **2 + 51 = 53 teks**.
5. **Prototype/interaksi**: `reactions` tidak dikembalikan untuk seluruh **155 node**; tujuan navigasi, link, keyboard focus, state hover/focus/disabled/loading/error, dan perilaku `Export`/`Detail`/pagination tidak diketahui. Karena itu hubungan dengan kartu `ABSENSI GURU` di `Desktop - 14` tetap hipotesis.
6. **Auto Layout dan constraints**: `layoutMode` tidak dikembalikan untuk seluruh **24 FRAME + 2 INSTANCE**; `constraints` tidak dikembalikan untuk seluruh **155 node**; padding, `itemSpacing`, alignment sumbu, dan responsive breakpoints tidak tersedia.
7. **Komponen**: `componentId`/`mainComponent` tidak dikembalikan untuk `96:514` dan `96:552`; nama komponen sumber (`qlementine-icons:user-16`), overrides, dan properti instance tidak dirinci.
8. **Design token/style**: `boundVariables` dan referensi `styles` tidak dikembalikan untuk seluruh **155 node**; kepatuhan design system tidak dapat diverifikasi menyeluruh.
9. **Isi aset gambar**: `96:521` hanya memiliki fill `IMAGE` tanpa konten/URL/alt; piksel logo sebenarnya tidak dapat dibaca.
10. **Batas visual fill tersembunyi**: status **24 hidden fill** `#ffffff` diketahui dari metadata, tetapi apakah benar-benar tidak tampil di semua renderer/ekspor belum diuji.
11. **Properti stroke/fill yang tidak lengkap**: `strokeAlign`/`dashPattern` tidak dikembalikan pada **18 node ber-stroke**; `fills` tidak dikembalikan pada `135:431`, `136:466`, `96:520`, `96:554`, `96:555`, `96:556`, `96:560`, `135:443`, `135:445`, `135:446`, `135:451`, `135:452`, `135:453`. `blendMode` dan path vektor tidak dirinci.
12. **Makna data dan status desain**: apakah data absensi final/dummy, apakah spasi ganda/typo/indentasi disengaja, dan apakah susunan saat ini draft atau final tidak dapat dipastikan.
13. **Halaman/frame lain**: hanya `Desktop - 18` (`96:512`) yang diaudit; rujukan silang ke hub Laporan `Desktop - 14` dan pasangan kembar `Desktop - 16`/`Desktop - 17` diambil dari dokumentasi audit sebelumnya, bukan pembacaan ulang pada audit ini.

---

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **155 node** (1 root + 37 child langsung + 117 internal); **53 node `TEXT`**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **22** (`T-01`–`T-22`; P1 = 2, P2 = 9, P3 = 11).
- **Potensi masalah visual belum diverifikasi**: **22** (`V-01`–`V-22`; P1 = 2, P2 = 9, P3 = 11).
- **Total temuan + potensi visual**: **44**.
- **Perlu konfirmasi konten**: **10 butir** (`J.1`–`J.10`, lihat §9.2, tidak termasuk 22 potensi visual).
- **Total butir audit**: **54** (22 temuan metadata + 22 potensi visual + 10 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan metadata yang terbukti kritis/blocking. |
| **P1** | 2 (`T-01`, `T-03`) | 2 (`V-01`, `V-03`) | 4 | Kontras menu aktif 1.86:1; pagination kotak kosong/label bergeser/panah keluar root. |
| **P2** | 9 (`T-02`, `T-04`–`T-11`) | 9 (`V-02`, `V-04`–`V-11`) | 18 | Overlap jam/status, panah topbar, vector overshoot, sidebar/highlight keluar root, label aktif, panah heading, Export, teks status, pitch baris. |
| **P3** | 11 (`T-12`–`T-22`) | 11 (`V-12`–`V-22`) | 22 | Risiko indentasi ikon, topbar y, ikon sidebar, hidden fill, area logo, lebar `Frame 5`, header ganda, metadata tipografi, radius/styling, ikon kartu guru, geometri pusat header/data. |
| **Total** | **22** | **22** | **44** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** — ambil screenshot/ekspor `Desktop - 18` untuk memeriksa keterbacaan menu `Laporan` (`T-01`) dan pagination (`T-03`).
2. **Perbaiki kontras menu aktif (P1)** — ganti warna teks/ikon `96:535` atau highlight `96:683` agar mencapai ambang kontras; selaraskan label dengan highlight (`T-07`).
3. **Desain ulang pagination (P1)** — konfirmasi apakah kotak pertama/keenam placeholder prev/next; isi panah di dalam kotak atau hapus kotak kosong; sejajarkan label; pindahkan panah/vector `136:495`–`136:498` ke dalam kartu dan root (`T-03`).
4. **Rapikan geometri P2** — posisikan panah topbar dan vector di dalam root/frame (`T-04`, `T-05`), evaluasi bleed sidebar/highlight (`T-06`), sejajarkan label aktif (`T-07`), perbaiki panah heading (`T-08`), seimbangkan komposisi Export dan pertimbangkan memindahkannya ke dalam `Group 5` (`T-09`), perbaiki teks status (`T-10`), serta samakan pitch baris (`T-11`).
5. **Periksa overlap jam/status (P2)** — verifikasi render text box jam vs pill status (`T-02`); sesuaikan lebar kolom atau posisi pill bila terbukti beririsan.
6. **Rapikan struktur tabel (P3)** — samakan lebar `Frame 5` dengan kartu (`T-17`), hilangkan header ganda/overflow (`T-18`).
7. **Rapikan sidebar, logo, dan topbar (P3)** — seragamkan ikon/label (`T-12`, `T-14`), sejajarkan topbar (`T-13`), periksa frame logo kosong dan overlap vector 2875 px2 (`T-16`), uji 24 hidden fill `#ffffff` (`T-15`), seragamkan radius/styling (`T-20`), dan pitch ikon kartu guru (`T-21`).
8. **Lengkapi metadata tipografi (P3)** — lengkapi `fontSize`/`fontName`/`lineHeight`/alignment dan verifikasi geometri pusat header/data (`T-19`, `T-22`); ingat `T-22` murni geometri dan header dapat saja left-aligned.
9. **Konfirmasi konten (10 butir J.1–J.10)** — selesaikan pertanyaan §9.2 sebelum desain dijadikan acuan final implementasi.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** — seluruh **155 node** (1 root + 37 child langsung + 117 internal) berhasil dibaca; identitas frame, fungsi halaman, hierarki, **53 teks**, warna, properti visual, geometri, dan kontras terhitung telah didokumentasikan. Total temuan metadata **22** (`T-01`–`T-22`; P1 = 2, P2 = 9, P3 = 11).
- **Audit visual: belum lengkap** — belum ada pemeriksaan screenshot/render, sehingga **22 potensi visual** (`V-01`–`V-22`) serta dampak tampilan dari temuan `T-*` tetap berstatus potensi. Diperlukan verifikasi visual, terutama kelompok P1, sebelum desain dijadikan acuan final penyelarasan website.
- **Konten**: terdapat **10 butir** yang perlu konfirmasi konten (`J.1`–`J.10`, §9.2).
- **Hubungan halaman**: `Desktop - 18` adalah halaman baru **Absensi Guru** yang **berdiri sendiri**; **bukan** kembaran struktur `Desktop - 17` (37 vs 91 child langsung; tanpa filter/search). Satu-satunya pasangan kembar yang tercatat adalah **Desktop - 16 & Desktop - 17**. Hubungan dengan kartu `ABSENSI GURU` di hub Laporan **Desktop - 14** masih **hipotesis** karena data prototype tidak tersedia.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-18.md`.

