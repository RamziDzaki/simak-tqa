# Audit Desain Figma — Halaman Absensi Santri / Daftar Absensi Santri (`Desktop - 17`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 17** (`95:140`) · Tanggal audit: 2026-12-21.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan dilakukan menggunakan `ping`, `get_mode`, `get_channel`, dan `nodes(method: "get")` per node; laporan disusun dari metadata FigCraft. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Rujukan silang: halaman baru ini adalah tujuan kartu **`ABSENSI SANTRI`** di hub Laporan **Desktop - 14 (`87:2407`)** dan merupakan **kembaran struktur** dengan **Desktop - 16 (`88:2801`)** — lihat §2 dan J.5.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **4 ms**). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**.

| No | Nama Frame | Node ID | Ukuran | Status sebelum audit Desktop - 17 |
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
| 15 | Desktop - 17 | `95:140` | 1440×1024 | Belum diaudit (diaudit di dokumen ini) |
| 16 | Desktop - 18 | `96:512` | 1440×1024 | Belum diaudit |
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
- Sudah diaudit sebelum dokumen ini: **14** (Desktop - 1–7, 9, 10, 11, 13, 14, 15, 16).
- Belum diaudit sebelum dokumen ini: **18** (Desktop - 17–19, 21–25, 27–36).
- **Desktop - 8: tidak ditemukan.**
- **Desktop - 12: tidak ditemukan.**
- Nomor lain yang juga tidak ditemukan di Page 1: **Desktop - 20** dan **Desktop - 26**.
- Setelah audit Desktop - 17: progres **15 dari 32 frame**; frame berikutnya sesuai urutan Page 1 adalah **Desktop - 18 (`96:512`)**.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **4 ms** |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `95:140`, nama `Desktop - 17`, tipe `FRAME` |
| Posisi root di page | `(11438,173)` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **21 node** (`#ffffff`, `visible:false` pada fill) pada 19 FRAME non-root + 2 INSTANCE |
| Jumlah child langsung | **91 node** (43 `TEXT` + 48 non-teks) |
| Total node unik | **170 node** = 1 root + 91 child langsung + 78 node internal |
| Kedalaman maksimum | Level 3 di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 91; depth 2 = 70; depth 3 = 8 |
| Node gagal diperoleh | **0 node unik** — seluruh 170 node berhasil dibaca |

Distribusi tipe seluruh 170 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 21 | 1 | 19 | 1 |
| `RECTANGLE` | 33 | 0 | 25 | 8 |
| `INSTANCE` | 2 | 0 | 2 | 0 |
| `VECTOR` | 34 | 0 | 2 | 32 |
| `TEXT` | 78 | 0 | 43 | 35 |
| `GROUP` | 2 | 0 | 0 | 2 |
| **Total** | **170** | **1** | **91** | **78** |

- **0 node** `visible:false`; seluruh node visible true.
- **21 hidden fill** `#ffffff` (`visible:false` pada fill): 19 FRAME (`95:143`, `95:147`, `95:153`, `95:165`, `95:167`, `95:169`, `95:171`, `95:173`, `95:178`, `95:181`, `136:600`, `95:257`, `95:279`, `95:290`, `95:292`, `95:294`, `95:296`, `95:472`, `95:187`) + 2 INSTANCE (`95:142`, `95:180`).
- Tidak ada `layoutMode`, padding Auto Layout, `itemSpacing`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.

## 2. Fungsi dan Isi Halaman (A)

Berdasarkan metadata yang ditemukan, `Desktop - 17` adalah **halaman baru** admin **Absensi Santri** yang menampilkan **Daftar Absensi Santri** beserta filter, pencarian, aksi, dan pagination. Halaman merupakan frame top-level baru (bukan variasi state/modal dan bukan di dalam frame induk). Halaman ini adalah tujuan kartu `ABSENSI SANTRI` pada hub Laporan **Desktop - 14** dan merupakan **kembaran struktur** **Desktop - 16** (pola filter + tabel + pagination yang sama). Halaman menampilkan sidebar navigasi, topbar, heading, kartu filter + search, kartu tabel absensi 5 baris, dan pagination.

- **Judul halaman**: `Absensi Santri` / `Kelola Absensi Santri TQA Darussalam` (`95:189`, mixed run dalam satu node teks).
- **Judul tabel**: `Daftar Absensi Santri` (`95:202`).
- **Peran pengguna**: admin — akun `Admin` / `wellyzahra@gmail.com` muncul di sidebar (`95:146`) dan topbar (`95:177`).
- **Sidebar**:
  - Background `95:141` hijau `#0c6b53`; highlight menu aktif `96:679` `#2dd4c0` berada di belakang menu **Laporan** (`95:163`), bukan menu bernama `Absensi Santri`; instance ikon user `95:142`; frame logo `95:143` (1 child vector `95:144`, hidden fill); image `95:149` (`image 6`); brand `TQA Darussalam` (`95:145`); akun admin `95:146`; hamburger `95:147` (+`95:148`).
  - Menu lain: Dashboard `95:152`, Kelola User `95:159`, Mata Pelajaran `95:160`, Kelola kelas `95:161`, Kelola Jadwal `95:162`, Laporan `95:163`, Logout `95:164`; ikon menu `95:153` (+4 vector `95:154`–`157`), vector bebas `95:158`, `95:165`→`95:166`, `95:167`→`95:168`, `95:169`→`95:170`, `95:171`→`95:172`, `95:173`→`95:174`/`95:175`.
- **Topbar**: tanggal `Kamis, 15 Oktober  2026` (`95:176`, dua spasi sebelum `2026`), akun admin `95:177`, frame panah `95:178`→vector `95:179`, instance user `95:180` (+2 vector), frame lonceng `95:181`→group `95:182`→vector `95:183`/`95:184`, dan garis pemisah `95:185` di `x=358..1440`.
- **Heading**: oval `95:151` (`78×71`, `#e5f4f1`, opacity 0.99), frame panah `95:187` (48×48) + vector `95:188` (`#0c6b53` stroke), dan teks heading `95:189` (`Absensi Santri` / `Kelola Absensi Santri TQA Darussalam`).
- **Filter dan pencarian**: kartu `95:190` (998×140, radius 10, stroke `#dce2e7`, shadow hijau) berisi label `Kelas`, `Mata Pelajran`, `Tahun`, `Semester`; empat kotak input putih radius 10 (`95:281`–`95:284`) dengan nilai `Mutawassit A`, `Tahsin`, `2026`, `Ganjil`; tiga panah dropdown (`95:290`, `95:292`, `95:294`); ikon kalender `95:296`; kotak pencarian `95:307` (`Cari Nama Santri...` `95:475`, ikon search `95:472`→`95:473`); tombol hijau `Tampilkan` (`95:191`, teks `95:192`, vector putih `95:289`).
- **Tabel absensi**:
  - `Frame 3` (`95:197`) membungkus kartu tabel `95:198` (998×535), divider `95:199`/`95:200`, header strip `95:201`, judul `Daftar Absensi Santri` (`95:202`), tombol `Export` (`136:596`, teks `136:598`, ikon `136:600`→`136:601`/`136:602`), header 8 kolom (`No`, `Nama Santri`, `Kelas`, `Hadir`, `Izin`, `Sakit`, `Alpha`, `Aksi`), latar Detail baris 1–3 (`95:207`–`95:209`), serta baris 1–3.
  - Lima baris data: `1 Welly Zahra Mutawassit A 15 1 0 0`; `2 Welly Zahra Mutawassit A 16 0 0 0`; `3 Welly Zahra Mutawassit A 14 1 0 1`; `4 Welly Zahra Mutawassit A 16 0 0 0`; `5 Welly Zahra Mubtad’i 16 0 0 0`. Setiap baris memiliki tombol `Detail`; baris 1 memiliki teks `Detail` liar tambahan `95:221` di dalam `Frame 3`.
  - Baris 4–5 terpecah: teks dan tombol Detail berada di root, sedangkan pembungkus `Frame 3` tetap memuat baris 1–3.
- **Pagination**: 7 posisi kotak (`35×33`, radius 2, stroke `#000000`) di `y=964` dengan satu kotak duplikat identik (`95:255`/`95:256`), label `1`, `2`, `3`, `...`, `10`, serta dua panah 18×36 (`95:257`, `95:279`) yang turun ke bawah root.
- Tidak ditemukan modal, dropdown terbuka, empty state, error state, loading state, atau footer. State UI statis default.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `95:140` memiliki **91 child langsung**: 23 node filter (termasuk search), 22 node sidebar, 6 node topbar, 3 node heading, dan 37 node tabel/pagination di root (termasuk `Frame 3`).
- **Tidak ada wrapper halaman**; struktur mayoritas datar dan posisi diatur manual. `Frame 3` adalah satu-satunya frame induk tabel, dengan `clipsContent:false`.
- **78 node `TEXT`**: 43 child langsung root + 35 internal (35 di antaranya berada di dalam `Frame 3`: 1 judul, 8 header, 1 Export, 24 teks baris 1–3, 1 teks liar).
- **`Frame 3` (`95:197`)**: 44 child langsung + 2 vector turunan (`136:601`/`136:602` di dalam frame ikon `136:600`) = 46 node turunan; subtree termasuk `Frame 3` sendiri = 47 node. `95:198` kartu 998×535 berada di lokal `(37,0)` → global `417..1415 × 472..1007`, melewati bawah `Frame 3` (`y=799`) sebanyak **208 px**.
- **2 INSTANCE**: `95:142` (ikon user sidebar, 2 vector turunan) dan `95:180` (ikon user topbar, 2 vector turunan).
- **2 GROUP internal**: `95:182` (isi lonceng topbar, 2 vector) dan `95:297` (isi ikon kalender filter, 4 vector).
- **2 VECTOR langsung root**: `95:158` (ikon bebas sidebar) dan `95:289` (vector putih pada tombol Tampilkan); 32 VECTOR internal lainnya.
- **21 hidden fill** `#ffffff` pada 19 FRAME + 2 INSTANCE (lihat §1 dan §8 T-05).
- **Rantai terdalam (depth 3)**:
  - `95:181` → `95:182` → `95:183` / `95:184`
  - `95:296` → `95:297` → `95:298` / `95:299` / `95:300` / `95:301`
  - `95:197` → `136:600` → `136:601` / `136:602`
  - `95:143` → `95:144`; `95:147` → `95:148`; `95:142` → `I95:142;14:14` / `I95:142;14:15`; `95:180` → `I95:180;14:14` / `I95:180;14:15`
  - `95:153` → `95:154`–`95:157`; `95:165` → `95:166`; `95:167` → `95:168`; `95:169` → `95:170`; `95:171` → `95:172`; `95:173` → `95:174` / `95:175`
  - `95:290` → `95:291`; `95:292` → `95:293`; `95:294` → `95:295`; `95:472` → `95:473`
  - `95:257` → `95:258`; `95:279` → `95:280`
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root | Internal | Total node |
|---|---:|---:|---:|
| Root frame | 1 | 0 | 1 |
| Sidebar (bg, highlight, instance, frame logo + vector, image, hamburger, 7 ikon, 9 teks) | 22 | 14 | 36 |
| Topbar (tanggal, akun, panah, instance user, lonceng, divider) | 6 | 6 | 12 |
| Heading (oval, frame panah, teks) | 3 | 1 | 4 |
| Filter (kartu, 4 input, search, 3 panah, kalender, tombol, vector, 10 teks) | 23 | 9 | 32 |
| Tabel & pagination (`Frame 3` + elemen root + turunan) | 37 | 48 | 85 |
| **Total** | **91** | **78** | **170** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 17 (95:140, FRAME 1440×1024, clipsContent:true, 91 child langsung)
├─ Sidebar (22 child): 95:141 bg; 96:679 highlight; 95:143 FRAME logo (→95:144);
│  95:149 image; 95:147 hamburger (→95:148); 95:142 INSTANCE user (+2 vector);
│  95:153 (+4 vector); 95:158 vector bebas; 95:165→166; 95:167→168;
│  95:169→170; 95:171→172; 95:173→174/175; 9 teks menu/akun
├─ Topbar (6 child): 95:176 tanggal; 95:177 akun;
│  95:178 FRAME panah (+95:179); 95:180 INSTANCE user (+2 vector);
│  95:181 FRAME lonceng (95:182 GROUP → 95:183/95:184); 95:185 divider
├─ Heading (3): 95:151 oval; 95:187 FRAME panah (+95:188 vector); 95:189 teks
├─ Filter (23): 95:190 kartu; 4 input; 95:307 search; 3 FRAME panah (+3 vector);
│  95:296 FRAME kalender (95:297 GROUP → 4 vector); 95:472 FRAME ikon search
│  (+95:473 vector); 95:191 tombol; 95:289 vector; 10 teks label/nilai/tombol/placeholder
├─ Frame 3 (95:197, 44 child langsung + 2 vector turunan = 47 subtree):
│  95:198 kartu; 95:199/95:200 divider; 95:201 header strip; 95:202 judul;
│  136:596 tombol Export; 136:600 FRAME ikon (+136:601/136:602); 95:207–209 latar Detail;
│  8 header teks; baris 1–3 (24 teks) + 1 teks liar 95:221
└─ Tabel/pagination di root (36 node): 95:274–276 divider; 95:270/95:271 latar Detail;
   8 rect pagination; 2 FRAME panah pagination (95:257→95:258, 95:279→95:280);
   5 label pagination; 16 teks baris 4–5
```

## 4. Inventaris Komponen Non-Teks (92 Node) (C)

> Seluruh **78 node `TEXT`** dirinci pada §5. Bagian ini memuat **92 node non-teks** = root 1 + 48 child langsung non-teks + 43 internal. Koordinat child langsung root ditulis dalam koordinat root; koordinat node di dalam `Frame 3` mengikuti koordinat global yang tercatat.

### 4.1 Child Langsung Root Non-Teks — Sidebar (13 node)

| Kelompok | Jumlah | Node ID | Properti / peran |
|---|---:|---|---|
| Background sidebar | 1 | `95:141` | RECTANGLE `(-22,-20)` 380×1110, fill `#0c6b53`, r5; keluar root 22/20/66 |
| Highlight menu aktif | 1 | `96:679` | RECTANGLE `(-9,685)` 345×71, fill `#2dd4c0`, r5; keluar root kiri 9 |
| Frame logo | 1 | `95:143` | FRAME `(123,116)` 69×69, hidden fill `#ffffff`, clip true; **1 child** `95:144` VECTOR `(128.75,121.75)` 57.5×57.5 fill+stroke `#ffffff` sw2 |
| Image logo | 1 | `95:149` | RECTANGLE `(109,112)` 98×63, fill `IMAGE` (`image 6`); isi tidak tersedia |
| Hamburger | 1 | `95:147` | FRAME `(20,26)` 54×54, hidden fill `#ffffff`; child `95:148` VECTOR `(26.75,37.25)` 40.5×31.5, stroke `#ffffff` sw5 |
| Instance ikon user sidebar | 1 | `95:142` | INSTANCE `(29,268)` 61×55, hidden fill `#ffffff`; 2 vector internal `I95:142;14:14` `(48.063,281.75)` 22.875×20.625 dan `I95:142;14:15` `(29,268)` 61×55 |
| Ikon Dashboard | 1 | `95:153` | FRAME `(34,339)` 46×46, hidden fill `#ffffff`; 4 VECTOR `95:154`–`95:157` |
| Ikon Kelola User | 1 | `95:158` | VECTOR langsung root `(37,417)` 46×35, fill `#ffffff` |
| Ikon Mata Pelajaran | 1 | `95:165` | FRAME `(39,483)` 41×41, hidden fill; child `95:166` VECTOR |
| Ikon Kelola kelas | 1 | `95:167` | FRAME `(42,558)` 36×36, hidden fill; child `95:168` VECTOR |
| Ikon Kelola Jadwal | 1 | `95:169` | FRAME `(43,635)` 36×36, hidden fill; child `95:170` VECTOR |
| Ikon Laporan | 1 | `95:171` | FRAME `(51,706)` 29×29, hidden fill; child `95:172` VECTOR |
| Ikon Logout | 1 | `95:173` | FRAME `(43,771)` 37×37, hidden fill; 2 VECTOR `95:174`/`95:175` |
| **Total** | **13** | | |

Teks sidebar (`95:145`, `95:146`, `95:152`, `95:159`–`95:164`) dirinci di §5.

### 4.2 Child Langsung Root Non-Teks — Topbar dan Heading (6 node)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `95:178` | Frame panah topbar | FRAME | `(1425,48)` | 23×46 | hidden fill `#ffffff`; `clipsContent:true`; child `95:179` VECTOR absolut `(1443.373,83.439)` 13.673×24.859 `#465362` |
| `95:180` | Instance ikon user topbar | INSTANCE | `(1084,33)` | 49×48 | hidden fill `#ffffff`; vector internal `I95:180;14:14` `(1099.313,45)` 18.375×18 dan `I95:180;14:15` `(1084,33)` 49×48 `#0c6b53` |
| `95:181` | Frame lonceng topbar | FRAME | `(1010,38)` | 40×40 | hidden fill `#ffffff`; child `95:182` GROUP `(1016.666,41.333)` 26.667×33.333 → vector `95:183` `(1023.332,49.667)` 26.667×28.333 dan `95:184` `(1033.333,44.667)` 6.667×5 stroke `#465362` sw2 |
| `95:185` | Garis pemisah topbar | RECTANGLE | `(358,115)` | 1082×2 | fill `#dce2e7`, r0; `x=358..1440` |
| `95:151` | Oval heading | RECTANGLE | `(410,144)` | 78×71 | fill `#e5f4f1`, r99, opacity **0.99** |
| `95:187` | Frame panah heading | FRAME | `(473,156)` | 48×48 | hidden fill `#ffffff`; `clipsContent:true`; child `95:188` VECTOR `(481,166)` 32×28, stroke `#0c6b53` sw4 |

Teks topbar `95:176`/`95:177` dan teks heading `95:189` dirinci di §5.

### 4.3 Child Langsung Root Non-Teks — Filter dan Search (13 node)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `95:190` | Kartu filter | RECTANGLE | `(418,241)` | 998×140 | fill `#ffffff`, r10, stroke `#dce2e7` sw1; DROP_SHADOW `#61b55c80` r4 offset `(0,4)` opacity 0.5 |
| `95:281` | Input Kelas | RECTANGLE | `(473,300)` | 262×51 | fill `#ffffff`, r10, stroke `#dce2e7` sw1 |
| `95:282` | Input Mata Pelajaran | RECTANGLE | `(769,300)` | 186×51 | sama dengan `95:281` |
| `95:283` | Input Tahun | RECTANGLE | `(989,300)` | 155×51 | sama dengan `95:281` |
| `95:284` | Input Semester | RECTANGLE | `(1178,300)` | 180×51 | sama dengan `95:281` |
| `95:307` | Kotak search | RECTANGLE | `(417,405)` | 616×51 | fill `#ffffff`, r10, stroke `#dce2e7` sw1 |
| `95:290` | Frame panah dropdown Kelas | FRAME | `(730,317)` | 23×46 | hidden fill `#ffffff`; `clipsContent:true`; child `95:291` VECTOR `(748.373,352.439)` 13.673×24.859 `#465362` (keluar frame kanan 9.0465 / bawah 14.2984) |
| `95:292` | Frame panah dropdown Mapel | FRAME | `(955,316)` | 23×46 | hidden fill `#ffffff`; child `95:293` VECTOR `(973.373,351.439)` 13.673×24.859 `#465362` (keluar frame 9.0465/14.2984) |
| `95:294` | Frame panah dropdown Tahun | FRAME | `(1351,313)` | 23×46 | hidden fill `#ffffff`; child `95:295` VECTOR `(1369.373,348.439)` 13.673×24.859 `#465362` (keluar frame 9.0465/14.2984) |
| `95:296` | Frame ikon kalender | FRAME | `(1107,310)` | 30×30 | hidden fill `#ffffff`; child `95:297` GROUP `(1110.763,312.2)` 22.475×24.6 → 4 VECTOR `95:298`–`95:301` (`95:298` `(1114.525,316.525)` 22.475×6.563 `#465362` opacity **0.2**; `95:299` 22.475×22.475 stroke sw1.5; `95:300` 20.925×8.675 stroke sw1.5; `95:301` 13.438×6.55 fill+stroke sw1.5) |
| `95:472` | Frame ikon search | FRAME | `(433,410)` | 41×41 | hidden fill `#ffffff`; child `95:473` VECTOR `(438.845,415.847)` 29.756×29.754 `#465362` |
| `95:191` | Background tombol Tampilkan | RECTANGLE | `(1115,402)` | 297×57 | fill `#0c6b53`, r7, stroke `#0c6b53` sw1 |
| `95:289` | Vector putih tombol Tampilkan | VECTOR | `(1185,417)` | 30×34 | fill `#ffffff`, berada di dalam tombol `95:191` |
| **Total** | | | | | **13 node** |

Teks filter/search (`95:193`–`95:196`, `95:285`–`95:288`, `95:475`, `95:192`) dirinci di §5.

### 4.4 Child Langsung Root Non-Teks — Tabel dan Pagination (16 node)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `95:197` | `Frame 3` — container tabel | FRAME | `(380,472)` | 1045×327 | `clipsContent:false`; 44 child langsung + 2 vector turunan; lihat §4.5 |
| `95:274` | Divider tabel baris 4 | RECTANGLE | `(1408,824)` | 986×2 | fill `#e9edf0`, r5; keluar kartu/root |
| `95:275` | Divider tabel baris 5 | RECTANGLE | `(1408,890)` | 986×2 | sama dengan `95:274` |
| `95:276` | Divider tabel bawah | RECTANGLE | `(1408,956)` | 986×2 | sama dengan `95:274` |
| `95:270` | Background tombol Detail baris 4 | RECTANGLE | `(1320,839)` | 74×34 | fill `#e5f4f1`, r7; berada di root (baris 4 terpecah) |
| `95:271` | Background tombol Detail baris 5 | RECTANGLE | `(1320,907)` | 74×34 | fill `#e5f4f1`, r7; berada di root (baris 5 terpecah) |
| `95:255` | Kotak pagination pertama | RECTANGLE | `(769,964)` | 35×33 | fill `#ffffff`, r2, stroke `#000000` sw1; duplikat identik `95:256` |
| `95:256` | Kotak pagination duplikat | RECTANGLE | `(769,964)` | 35×33 | identik dengan `95:255` |
| `95:259`–`95:264` (6 kotak lain) | 6 kotak pagination lain | RECTANGLE | `x=808/847/886/925/964/1003`, `y=964` | 35×33 | fill `#ffffff`, r2, stroke `#000000` sw1; ID: `95:264` x808, `95:263` x847, `95:262` x886, `95:261` x925, `95:260` x964, `95:259` x1003 (total 8 RECTANGLE pagination termasuk duplikat) |
| `95:257` | Frame panah pagination kiri | FRAME | `(792,999)` | 18×36 | hidden fill `#ffffff`; `clipsContent:true`; child `95:258` VECTOR `(806.379,1026.735)` 10.701×19.455; `y=999..1035` |
| `95:279` | Frame panah pagination kanan | FRAME | `(1010,999)` | 18×36 | hidden fill `#ffffff`; `clipsContent:true`; child `95:280` VECTOR `(1024.379,1026.735)` 10.701×19.455; `y=999..1035` |
| **Total** | | | | | **16 node** |

Teks tabel di root (16 teks baris 4–5 + 5 label pagination) dirinci di §5. Catatan: `95:258`/`95:280` adalah VECTOR turunan frame panah `95:257`/`95:279` (bukan child langsung root); 16 child langsung non-teks di atas sudah mencakup kedua frame panah tersebut.

### 4.5 Node Internal Non-Teks (43 node)

| Tipe | Jumlah | Node ID / kelompok |
|---|---:|---|
| `FRAME` | 1 | `136:600` — frame ikon tombol Export di dalam `Frame 3` `(1185,486)` 45×45, hidden fill `#ffffff`; 2 VECTOR `136:601` `(1192.969,516.469)` 29.063×8.438 dan `136:602` `(1197.625,493.031)` 19.749×23.161 `#0c6b53` |
| `GROUP` | 2 | `95:182` (isi lonceng topbar; 2 VECTOR `95:183`/`95:184`); `95:297` (isi ikon kalender filter; 4 VECTOR `95:298`–`95:301`) |
| `RECTANGLE` | 8 | Di dalam `Frame 3`: kartu `95:198` `(417,472)` 998×535 `#ffffff` r10 stroke `#dce2e7` sw1 + DROP_SHADOW `#61b55c80` r4 offset `(0,4)` opacity 0.5; divider `95:199` `y=692`, `95:200` `y=758` (`x=1408`, 986×2, `#e9edf0` r5); header strip `95:201` `(418,549)` 998×77 `#f1f7f5` r10; tombol Export `136:596` `(1146,482)` 245×54 `#e5f4f1` r7 stroke `#0c6b53` sw2; 3 latar Detail baris 1–3 `95:207` `(1320,642)`, `95:208` `(1320,707)`, `95:209` `(1320,773)`, semuanya 74×34 `#e5f4f1` r7 |
| `VECTOR` | 32 | Sidebar 14: `95:144`, `95:148`, `I95:142;14:14`, `I95:142;14:15`, `95:154`–`95:157` (4), `95:166`, `95:168`, `95:170`, `95:172`, `95:174`, `95:175`; Topbar 5: `95:179`, `I95:180;14:14`, `I95:180;14:15`, `95:183`, `95:184`; Heading 1: `95:188`; Filter 8: `95:291`, `95:293`, `95:295`, `95:298`–`95:301` (4), `95:473`; Tabel/pagination 4: `136:601`, `136:602`, `95:258`, `95:280` |
| **Total** | **43** | |

**Rekap inventaris non-teks**: root 1 + child langsung non-teks 48 (sidebar 13 + topbar/heading 6 + filter/search 13 + tabel/pagination 16) + internal non-teks 43 = **92 node**; ditambah 78 `TEXT` = **170 node**.

## 5. Tipografi dan Seluruh Teks (78 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 78 teks

- **Font family**: **Poppins** pada seluruh 78 teks.
- **Weight/style**: **63 SemiBold**, **9 Bold**, **6 Medium**.
- **Font size**: 25 (1), 24 (1), 21 (7), 20 (6), 18 (18), 16 (36), 15 (6); **tidak dikembalikan (3)**: `95:146`, `95:177`, `95:189`.
- **Line height**: `AUTO` untuk 69 teks; `PIXELS 28` untuk 9 teks.
- **Letter spacing**: `PERCENT 0` untuk seluruh 78 teks.
- **Text auto resize**: `NONE` untuk 69 teks; `HEIGHT` untuk 9 teks (`95:189`, `95:193`, `95:194`, `95:195`, `95:285`–`95:288`, `136:598`); `95:196` ber-`NONE` meski `lineHeight: PIXELS 28`.
- **Text truncation**: `DISABLED`; `maxLines: null` untuk seluruh 78 teks.
- **Alignment**: `textAlignHorizontal` dan `textAlignVertical` tidak dikembalikan untuk seluruh 78 teks.
- **Fill teks**: `#182433` (53), `#0c6b53` (14), `#ffffff` (10), `#647182` (1); seluruh teks visible, opacity 1.
- **Bounding box** di bawah adalah text box/line box metadata, **bukan** batas glyph aktual.
- Total karakter seluruh teks: **552** (termasuk line break, spasi ganda, dan karakter tanda baca).

### 5.2 Seluruh teks (koordinat absolut root)

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 1 | `95:145` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (62,200); 246×52 | brand sidebar |
| 2 | `95:146` | `Admin`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#ffffff` | (108,274); 218×79 | akun sidebar; fontSize tidak dikembalikan |
| 3 | `95:152` | `Dashboard` | SemiBold 21; `#ffffff` | (108,346); 246×52 | menu |
| 4 | `95:159` | `Kelola User` | SemiBold 21; `#ffffff` | (110,422); 246×52 | menu |
| 5 | `95:160` | `Mata Pelajaran` | SemiBold 21; `#ffffff` | (112,491); 246×52 | menu; benar (pembanding `95:194`) |
| 6 | `95:161` | `Kelola kelas` | SemiBold 21; `#ffffff` | (108,562); 246×52 | menu; lihat J.2 |
| 7 | `95:162` | `Kelola Jadwal` | SemiBold 21; `#ffffff` | (108,638); 246×52 | menu; box bertemu highlight 5 px |
| 8 | `95:163` | `Laporan` | SemiBold 21; `#ffffff` | (108,704); 246×52 | menu ter-highlight; lihat T-02 |
| 9 | `95:164` | `Logout` | SemiBold 21; `#ffffff` | (110,773); 246×52 | menu |
| 10 | `95:176` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | dua spasi sebelum `2026`; J.1 |
| 11 | `95:177` | `Admin`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#182433` | (1152,26); 218×79 | akun topbar; fontSize tidak dikembalikan |
| 12 | `95:189` | `Absensi Santri`<br>`Kelola Absensi Santri TQA Darussalam` | SemiBold; size —; lh AUTO; `#182433` | (524,144); 557×71 | heading; `HEIGHT`; fontSize tidak dikembalikan; J.2 |
| 13 | `95:193` | `Kelas` | SemiBold 18; `#182433` | (477,266); 316×28 | label filter; lh PIXELS 28; `HEIGHT`; overlap `95:194` 23×28 |
| 14 | `95:194` | `Mata Pelajran` | SemiBold 18; `#182433` | (770,266); 162×28 | label filter; lh PIXELS 28; `HEIGHT`; typo `Pelajran`; J.2 |
| 15 | `95:195` | `Tahun` | SemiBold 18; `#182433` | (993,266); 162×28 | label filter; lh PIXELS 28; `HEIGHT` |
| 16 | `95:196` | `Semester` | SemiBold 18; `#182433` | (1187,266); 162×30 | `lh PIXELS 28`, tetapi `textAutoResize:NONE`; tinggi 30 vs label lain 28 |
| 17 | `95:285` | `Mutawassit A` | SemiBold 20; `#182433` | (488,312); 196×28 | nilai filter; lh PIXELS 28; `HEIGHT` |
| 18 | `95:286` | `Tahsin` | SemiBold 20; `#182433` | (783,312); 90×28 | nilai filter; lh PIXELS 28; `HEIGHT` |
| 19 | `95:287` | `2026` | SemiBold 20; `#182433` | (1006,312); 94×28 | nilai filter; lh PIXELS 28; `HEIGHT` |
| 20 | `95:288` | `Ganjil` | SemiBold 20; `#182433` | (1202,311); 94×28 | nilai filter; lh PIXELS 28; `HEIGHT`; y311 vs lain y312 |
| 21 | `95:475` | `Cari Nama Santri...` | Medium 16; `#647182` | (495,419); 181×23 | placeholder search; tiga titik |
| 22 | `95:192` | `Tampilkan` | SemiBold 18; `#ffffff` | (1242,416); 100×29 | label tombol hijau `95:191` |
| 23 | `95:202` | `Daftar Absensi Santri` | Bold 20; `#182433` | (426,497); 248×52 | judul tabel |
| 24 | `136:598` | `Export` | SemiBold 20; `#0c6b53` | (1253,495); 94×28 | label tombol Export `136:596`; lh PIXELS 28; `HEIGHT`; J.2 |
| 25 | `95:224` | `No` | Bold 18; `#0c6b53` | (341,572); 218×52 | header; 17 px masuk area sidebar |
| 26 | `95:225` | `Nama Santri` | Bold 18; `#0c6b53` | (436,572); 218×52 | header; overlap `No` 123×52 |
| 27 | `95:203` | `Kelas` | Bold 18; `#0c6b53` | (636,572); 218×52 | header; overlap `Nama Santri` 18×52 |
| 28 | `95:204` | `Hadir` | Bold 18; `#0c6b53` | (785,572); 218×52 | header; overlap `Kelas` 69×52 |
| 29 | `95:205` | `Izin` | Bold 18; `#0c6b53` | (906,572); 218×52 | header; overlap `Hadir` 97×52 |
| 30 | `95:229` | `Sakit` | Bold 18; `#0c6b53` | (1016,572); 218×52 | header; overlap `Izin` 108×52 |
| 31 | `95:477` | `Alpha` | Bold 18; `#0c6b53` | (1137,572); 218×52 | header; overlap `Sakit` 97×52 |
| 32 | `95:206` | `Aksi` | Bold 18; `#0c6b53` | (1246,572); 218×52 | header; overlap `Alpha` 109×52; keluar root 24 px |
| 33 | `95:265` | `1` | Medium 18; `#182433` | (812,968); 28×23 | label pagination |
| 34 | `95:266` | `2` | Medium 18; `#182433` | (851,968) | label pagination |
| 35 | `95:267` | `3` | Medium 18; `#182433` | (890,968) | label pagination |
| 36 | `95:268` | `...` | Medium 18; `#182433` | (929,964) | label pagination; y964 (4 px lebih naik) |
| 37 | `95:269` | `10` | Medium 18; `#182433` | (969,968) | label pagination; J.4 |

| 38 | `95:213` | `1` | SemiBold 16; `#182433` | (444,644); 33×34 | nomor baris 1 |
| 39 | `95:210` | `Welly Zahra` | SemiBold 16; `#182433` | (487,645); 128×34 | nama baris 1 |
| 40 | `95:226` | `Mutawassit A` | SemiBold 16; `#182433` | (692,644); 119×34 | kelas baris 1 |
| 41 | `95:216` | `15` | SemiBold 16; `#182433` | (888,645); 128×34 | Hadir baris 1; overlap `Izin` 6×33 |
| 42 | `95:218` | `1` | SemiBold 16; `#182433` | (1010,644); 128×34 | Izin baris 1; overlap `Sakit` 24×32 |
| 43 | `95:479` | `0` | SemiBold 16; `#182433` | (1114,642); 31×34 | Sakit baris 1 |
| 44 | `95:481` | `0` | SemiBold 16; `#182433` | (1236,644); 31×34 | Alpha baris 1; overlap teks liar `95:221` 5×23 |
| 45 | `95:220` | `Detail` | SemiBold 15; `#0c6b53` | (1335,646); 56×25 | tombol Detail baris 1 |
| 46 | `95:214` | `2` | SemiBold 16; `#182433` | (444,715); 33×34 | nomor baris 2 |
| 47 | `95:212` | `Welly Zahra` | SemiBold 16; `#182433` | (487,714); 128×34 | nama baris 2 |
| 48 | `95:483` | `Mutawassit A` | SemiBold 16; `#182433` | (692,711); 119×34 | kelas baris 2 |
| 49 | `95:217` | `16` | SemiBold 16; `#182433` | (888,711); 128×34 | Hadir baris 2; overlap `Izin` 10×33 |
| 50 | `95:219` | `0` | SemiBold 16; `#182433` | (1006,710); 29×34 | Izin baris 2 |
| 51 | `95:493` | `0` | SemiBold 16; `#182433` | (1114,713); 29×34 | Sakit baris 2 |
| 52 | `95:495` | `0` | SemiBold 16; `#182433` | (1238,712); 29×34 | Alpha baris 2 |
| 53 | `95:222` | `Detail` | SemiBold 15; `#0c6b53` | (1335,711); 56×25 | tombol Detail baris 2 |
| 54 | `95:215` | `3` | SemiBold 16; `#182433` | (444,778); 33×34 | nomor baris 3 |
| 55 | `95:211` | `Welly Zahra` | SemiBold 16; `#182433` | (487,777); 128×34 | nama baris 3 |
| 56 | `95:485` | `Mutawassit A` | SemiBold 16; `#182433` | (692,776); 119×34 | kelas baris 3 |
| 57 | `95:238` | `14` | SemiBold 16; `#182433` | (888,779); 61×34 | Hadir baris 3 |
| 58 | `95:239` | `1` | SemiBold 16; `#182433` | (1006,780); 61×34 | Izin baris 3 |
| 59 | `95:499` | `0` | SemiBold 16; `#182433` | (1114,780); 29×34 | Sakit baris 3 |
| 60 | `95:497` | `1` | SemiBold 16; `#182433` | (1237,781); 29×34 | Alpha baris 3 |
| 61 | `95:223` | `Detail` | SemiBold 15; `#0c6b53` | (1335,777); 56×25 | tombol Detail baris 3 |
| 62 | `95:272` | `4` | SemiBold 16; `#182433` | (444,846); 33×34 | nomor baris 4 (root) |
| 63 | `95:253` | `Welly Zahra` | SemiBold 16; `#182433` | (487,843); 128×34 | nama baris 4 (root) |
| 64 | `95:487` | `Mutawassit A` | SemiBold 16; `#182433` | (692,841); 119×34 | kelas baris 4 (root) |
| 65 | `95:489` | `16` | SemiBold 16; `#182433` | (887,843); 30×34 | Hadir baris 4 (root) |
| 66 | `95:250` | `0` | SemiBold 16; `#182433` | (1000,844); 28×34 | Izin baris 4 (root) |
| 67 | `95:503` | `0` | SemiBold 16; `#182433` | (1114,843); 28×34 | Sakit baris 4 (root) |
| 68 | `95:501` | `0` | SemiBold 16; `#182433` | (1231,846); 28×34 | Alpha baris 4 (root) |
| 69 | `95:277` | `Detail` | SemiBold 15; `#0c6b53` | (1335,846); 56×25 | tombol Detail baris 4 (root) |
| 70 | `95:273` | `5` | SemiBold 16; `#182433` | (444,911); 33×34 | nomor baris 5 (root) |
| 71 | `95:254` | `Welly Zahra` | SemiBold 16; `#182433` | (486,912); 128×34 | nama baris 5 (root); x486 vs 487 |
| 72 | `95:252` | `Mubtad’i` | SemiBold 16; `#182433` | (712,912); 86×34 | kelas baris 5 (root); x712 vs 692; apostrof miring |
| 73 | `95:491` | `16` | SemiBold 16; `#182433` | (885,912); 30×34 | Hadir baris 5 (root) |
| 74 | `95:249` | `0` | SemiBold 16; `#182433` | (1003,910); 61×34 | Izin baris 5 (root) |
| 75 | `95:505` | `0` | SemiBold 16; `#182433` | (1114,908); 61×34 | Sakit baris 5 (root) |
| 76 | `95:507` | `0` | SemiBold 16; `#182433` | (1231,912); 61×34 | Alpha baris 5 (root) |
| 77 | `95:278` | `Detail` | SemiBold 15; `#0c6b53` | (1335,913); 56×25 | tombol Detail baris 5 (root) |
| 78 | `95:221` | `Detail` | SemiBold 15; `#182433` | (1185,642); 56×25 | **teks liar** di dalam `Frame 3`; overlap Alpha `95:481` 5×23 |

### 5.3 Catatan tipografi dan copy (fakta metadata)

- Sembilan teks **Bold**: judul tabel `95:202` dan delapan header kolom (`95:224`, `95:225`, `95:203`, `95:204`, `95:205`, `95:229`, `95:477`, `95:206`).
- Enam teks **Medium**: placeholder `95:475` dan lima label pagination `95:265`–`95:269`; sisanya 63 SemiBold.
- Seluruh teks sidebar memakai `#ffffff`; brand `SemiBold 25`, tujuh label menu `SemiBold 21`.
- `textAutoResize`: `HEIGHT` 9 (`95:189`, `95:193`–`95:195`, `95:285`–`95:288`, `136:598`); `NONE` 69 (sisanya). `95:196` ber-`NONE` meski `lineHeight: PIXELS 28`.
- Line height `PIXELS 28` untuk 9 teks: `95:193`–`95:196`, `95:285`–`95:288`, `136:598`; sisanya `AUTO` (termasuk `95:189` yang ber-`HEIGHT`).
- Anomali copy:
  - `95:176`: `Kamis, 15 Oktober  2026` — dua spasi sebelum `2026` (J.1).
  - `95:194`: `Mata Pelajran` — typo, seharusnya `Mata Pelajaran`; berbeda dari menu sidebar `95:160` yang sudah `Mata Pelajaran` (J.2).
  - `95:161`: `Kelola kelas` — huruf `k` kecil (J.2).
  - `95:164`/`136:598`: `Logout`/`Export` — istilah Inggris di antara label Indonesia (J.2).
  - `95:189`: heading `Absensi Santri` / `Kelola Absensi Santri TQA Darussalam` mengulang `Absensi Santri`, dan judul tabel `95:202` juga `Daftar Absensi Santri` (J.2).
  - `95:475`: tiga titik `...`; `95:252`: `Mubtad’i` memakai apostrof miring.
  - `95:221`: `Detail` liar di dalam `Frame 3` (T-15).
  - Data dummy: `Welly Zahra` muncul lima kali; `Mutawassit A` muncul empat kali di baris 1–4 dan sekali di filter; baris 5 memakai `Mubtad’i` (J.3).
- Karena seluruh `textAlign*` tidak dikembalikan, kecukupan ruang dan posisi glyph aktual belum dapat dipastikan tanpa render.

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Penggunaan utama |
|---|---|
| `#f9fafc` | background root |
| `#0c6b53` | sidebar `95:141`, tombol Tampilkan `95:191` (fill+stroke), stroke tombol Export `136:596`, stroke vector heading `95:188`, judul tabel `95:202`, 8 header kolom, 5 teks Detail (`#0c6b53`), ikon/instance topbar |
| `#2dd4c0` | highlight menu `Laporan` `96:679` |
| `#e5f4f1` | oval heading `95:151`, 5 latar detail/tombol Detail (`95:207`–`209`, `95:270`, `95:271`) |
| `#ffffff` **visible** | kartu filter `95:190`, 4 input, search `95:307`, kartu tabel `95:198`, 8 kotak pagination, teks sidebar/tombol Tampilkan, logo vector `95:144`, vector putih tombol `95:289`, isi ikon/vektor lain |
| `#ffffff` **hidden** | **21 node** hidden fill pada 19 FRAME + 2 INSTANCE (lihat §1, §8 T-05) |
| `#182433` | teks utama topbar, heading, filter, data tabel, Export, teks liar `95:221`, label pagination, judul tabel `95:202` |
| `#465362` | panah topbar `95:179`, panah dropdown `95:291`/`95:293`/`95:295`, lonceng/ikon kalender/search |
| `#647182` | placeholder search `95:475` |
| `#dce2e7` | stroke kartu filter/input/search/kartu tabel, divider topbar `95:185` |
| `#e9edf0` | 5 divider tabel (`95:199`, `95:200`, `95:274`–`95:276`) |
| `#f1f7f5` | header strip tabel `95:201` |
| `#000000` | stroke 8 kotak pagination |
| `IMAGE` | `95:149` (`image 6`); isi tidak tersedia |
| `#61b55c80` | warna `DROP_SHADOW` (opacity `0.5`) |

Catatan:
- Jumlah fill yang tercatat: `#0c6b53` 20; `#ffffff` 40 visible + 21 hidden; `#2dd4c0` 1; `#e5f4f1` 7; `#182433` 53; `#465362` 9; `#dce2e7` 1 fill + stroke; `#e9edf0` 5; `#f1f7f5` 1; `#647182` 1; `IMAGE` 1.
- **21 hidden fill** seluruhnya `#ffffff`; ini status properti fill, bukan node `visible:false`.
- Tidak ada node `visible:false`; seluruh node visible true.
- Isi/hash `IMAGE` `95:149` tidak tersedia.

### 6.2 Stroke, radius, shadow, dan effects

- **25 node ber-stroke**. Yang tercatat:
  - 8 kotak pagination: stroke `#000000` sw1, radius 2.
  - Kartu filter `95:190`, 4 input `95:281`–`95:284`, search `95:307`, kartu tabel `95:198`: stroke `#dce2e7` sw1, radius 10.
  - Tombol Tampilkan `95:191`: fill + stroke `#0c6b53` sw1, radius 7.
  - Tombol Export `136:596`: fill `#e5f4f1`, stroke `#0c6b53` sw2, radius 7.
  - Vector panah heading `95:188`: stroke `#0c6b53` sw4, tanpa fill (32×28).
  - Vector logo `95:144`: fill + stroke `#ffffff` sw2, radius 0.
  - Vector hamburger `95:148`: stroke `#ffffff` sw5.
  - Lonceng `95:183`/`95:184`: stroke `#465362` sw2; ikon kalender `95:299`–`95:301`: stroke `#465362` sw1.5.
  - Total node ber-stroke **25**.
- **Radius**: `2` pada 8 kotak pagination; `5` pada 7 node (sidebar `95:141`, highlight `96:679`, 5 divider `95:199`/`95:200`/`95:274`–`95:276`); `7` pada 7 node (tombol Tampilkan `95:191`, tombol Export `136:596`, 5 latar Detail `95:207`–`95:209`/`95:270`/`95:271`); `10` pada 8 node (kartu filter `95:190`, 4 input, search `95:307`, kartu tabel `95:198`, header strip `95:201`); `99` pada oval `95:151`; `0` pada 59 node; radius tidak tercatat/tidak ada pada 80 node.
- **Shadow**: `DROP_SHADOW`, radius `4`, warna `#61b55c80`, opacity `0.5`, offset `(0,4)` pada **2 node**: kartu filter `95:190` dan kartu tabel `95:198`.
- **Opacity non-1**: oval `95:151` = **0.99**; vector kalender `95:298` = **0.2**.
- **Effects lain**: tidak ada `BACKGROUND_BLUR` pada frame ini.
- Tidak ada `layoutMode`/Auto Layout, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

Kontras dihitung dari nilai HEX metadata, **bukan** hasil pengamatan render:

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | teks `Laporan` `95:163` dan ikon `95:171`/`95:172` di highlight `96:679` — **gagal** ambang 3:1/4.5:1 |
| `#ffffff` / `#0c6b53` | **6.47:1** | teks sidebar dan tombol Tampilkan |
| `#0c6b53` / `#e5f4f1` | **5.72:1** | teks/ikon hijau pada permukaan mint (tombol/ikon Detail) |
| `#0c6b53` / `#f1f7f5` | **5.97:1** | header tabel di atas header strip |
| `#0c6b53` / `#f9fafc` | **6.20:1** | elemen hijau di atas root |
| `#182433` / `#ffffff` | **15.68:1** | teks utama di atas putih |
| `#182433` / `#f9fafc` | **15.02:1** | teks utama di root |
| `#182433` / `#e5f4f1` | **13.85:1** | teks navy di permukaan mint |
| `#647182` / `#ffffff` | **4.97:1** | placeholder search |
| `#465362` / `#ffffff` | **7.85:1** | vektor/ikon abu di area putih |
| `#465362` / `#f9fafc` | **7.52:1** | panah di area root |

Hanya pasangan **putih di atas highlight `#2dd4c0`** yang gagal ambang kontras; pasangan teks utama, header tabel, tombol, placeholder, dan panah memenuhi ambang AA berdasarkan HEX metadata. Border kartu/divider bersifat dekoratif.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

Semua koordinat adalah koordinat root `1440×1024`; bounding box teks adalah line box metadata, bukan batas glyph.

### 7.1 Anchor utama dan jarak

| Elemen | Bounds |
|---|---|
| Root | `0..1440 × 0..1024` |
| Sidebar `95:141` | `-22..358 × -20..1090` |
| Highlight `96:679` | `-9..336 × 685..756` |
| Frame logo `95:143` | `123..192 × 116..185` |
| Image logo `95:149` | `109..207 × 112..175` |
| Vector logo `95:144` | `128.75..186.25 × 121.75..179.25` |
| Tanggal `95:176` | `393..690 × 47..85` |
| Profil topbar `95:177` | `1152..1370 × 26..105` |
| Arrow topbar frame `95:178` | `1425..1448 × 48..94` |
| Arrow topbar vector `95:179` | `1443.373..1457.046 × 83.439..108.298` |
| Divider topbar `95:185` | `358..1440 × 115..117` |
| Oval heading `95:151` | `410..488 × 144..215` |
| Frame panah heading `95:187` | `473..521 × 156..204` |
| Vector panah heading `95:188` | `481..513 × 166..194` |
| Heading text `95:189` | `524..1081 × 144..215` |
| Kartu filter `95:190` | `418..1416 × 241..381` |
| Input 1–4 | `473..735`, `769..955`, `989..1144`, `1178..1358` × `300..351` |
| Kotak search `95:307` | `417..1033 × 405..456` |
| Tombol Tampilkan `95:191` | `1115..1412 × 402..459` |
| `Frame 3` `95:197` | `380..1425 × 472..799` |
| Kartu tabel `95:198` | `417..1415 × 472..1007` |
| Header strip `95:201` | `418..1416 × 549..626` |
| Judul tabel `95:202` | `426..674 × 497..549` |
| Tombol Export `136:596` | `1146..1391 × 482..536` |
| Divider tabel `95:199`/`95:200`/`95:274`–`95:276` | `1408..2394 × {692,758,824,890,956}..+2` |
| Kotak pagination | `769..1038 × 964..997` |
| Arrow pagination kiri `95:257` | `792..810 × 999..1035` |
| Vector kiri `95:258` | `806.379..817.080 × 1026.735..1046.190` |
| Arrow pagination kanan `95:279` | `1010..1028 × 999..1035` |
| Vector kanan `95:280` | `1024.379..1035.080 × 1026.735..1046.190` |

### 7.2 Sidebar dan topbar

- **Sidebar**:
  - Background `95:141` keluar root kiri **22 px**, atas **20 px**, bawah **66 px**.
  - Highlight `96:679` keluar root kiri **9 px**.
  - Label aktif `Laporan` `95:163` (`108..354 × 704..756`) melewati kanan highlight (`336`) **18 px**; pusat y label **730** vs pusat highlight **720.5** (**+9.5 px**). Kotak label `Kelola Jadwal` `95:162` berakhir di `y=690`, sedangkan highlight mulai `y=685` → overlap vertikal **5 px**.
  - Label menu memakai x `108/110/112`; pitch vertikal `76/69/71/76/66/69 px`. Pusat x ikon `57–65.5` (rentang **8.5 px**); ukuran ikon **29–46 px**; satu ikon berupa vector bebas `95:158` (46×35).
  - **Area logo**: image `95:149` `(109,112)` 98×63; frame `95:143` `(123,116)` 69×69, hidden fill, **berisi 1 child** vector `95:144` `(128.75,121.75)` 57.5×57.5. Frame overlap image **69×59 px**; vector overlap image **57.5×53.25 px** dan turun **4.25 px** di bawah image (`y=179.25` vs `175`). Berbeda dari pola frame logo overlap image 69×57 pada Desktop - 11/13/14/15.
- **Topbar**:
  - Pusat y: tanggal `95:176` **66**, akun `95:177` **65.5**, user topbar `95:180` **57**, lonceng `95:181` **58**, panah `95:178` **71** → rentang **14 px**.
  - Frame panah `95:178` keluar root kanan **8 px**; vector `95:179` keluar frame kanan **9.0465 px** dan bawah **14.2984 px**, keluar root kanan **17.0465 px**; seluruh bbox vector di `x>1440`.
  - Divider `95:185` mulai tepat di tepi sidebar `x=358` dan berakhir di root `x=1440`.

### 7.3 Heading, filter, dan search

- **Heading**: oval `95:151` `410..488 × 144..215` (78×71, r99, opacity 0.99). Frame panah `95:187` `473..521 × 156..204` overlap oval **15×48 px**; vector `95:188` `481..513 × 166..194` hanya **7 px** berada di dalam oval secara horizontal dan menonjol **25 px** ke kanan oval. Frame berakhir `x=521`, berjarak **3 px** dari heading `95:189` mulai `x=524`.
- **Filter**:
  - Label `95:193` `Kelas` (`477..793 × 266..294`, 316×28) overlap label `95:194` `Mata Pelajran` (`770..932 × 266..294`) sebesar **23×28 px**.
  - Offset kiri label terhadap kotak: `+4`, `+1`, `+4`, `+9 px`. Lebar kotak `262/186/155/180 px`; gap antarkotak `34/34/34 px`. Tinggi label `28/28/28/30 px` (`95:196` `Semester` 30).
  - Offset nilai terhadap kotak: `+15`, `+14`, `+17`, `+24 px`. `Ganjil` `95:288` di `y=311` vs nilai lain `y=312`.
  - Panah dropdown:
    - `95:290` `(730,317)` keluar kotak 1 (`473..735 × 300..351`) **18 px** kanan / **12 px** bawah; vector `95:291` keluar kotak **27.046 px** kanan / **26.298 px** bawah dan keluar frame **9.0465/14.2984 px**.
    - `95:292` `(955,316)` keluar kotak 2 (`769..955 × 300..351`) **23 px** kanan / **11 px** bawah; vector `95:293` keluar kotak **32.046 px** kanan / **25.298 px** bawah dan keluar frame **9.0465/14.2984 px**.
    - `95:294` `(1351,313)` keluar kotak 4 (`1178..1358 × 300..351`) **16 px** kanan / **8 px** bawah; vector `95:295` keluar kotak **25.046 px** kanan / **22.298 px** bawah dan keluar frame **9.0465/14.2984 px**.
    - Kalender `95:296` `(1107,310)` 30×30 berada di dalam kotak 3 (`989..1144 × 300..351`), margin kanan **7 px**, atas **10 px**, bawah **11 px**.
  - Kartu filter `95:190` berakhir di `x=1416`, tombol `95:191` `1115..1412 × 402..459` berada **21 px** di bawah kartu (`y=381`), dan berakhir **4 px** di kiri kartu.
  - Search: kotak `95:307` `417..1033 × 405..456`; ikon frame `95:472` `(433,410) 41×41`; placeholder `95:475` `495..676 × 419..442`; ruang kosong horizontal dalam kotak **357 px** (1033−676).
- **Komposisi tombol**:
  - Tampilkan `95:191` center `(1263.5,430.5)`; vector `95:289` center `(1200,434)` → **3.5 px** di bawah pusat tombol; teks `95:192` center x `1292` → **+28.5 px** dari pusat tombol x; union vector+teks center y `433.5` → **+3 px**.
  - Export `136:596` center `(1268.5,509)`; teks `136:598` center x `1300` → **+31.5 px**; frame ikon `136:600` + teks union center x `1266` (−2.5 px dari tombol); vector terlihat `136:601`/`136:602` + teks center `1269.984` (+1.48 px). Tinggi tombol Tampilkan `57 px` vs Export `54 px` vs input `51 px`.

### 7.4 Tabel dan pagination

- `Frame 3` `95:197` `380..1425 × 472..799` (`clipsContent:false`) membungkus kartu `95:198` `417..1415 × 472..1007` → kartu melewati bawah `Frame 3` **208 px**. Kartu masih di dalam root (`y=1007 < 1024`, sisa **17 px**).
- Header strip `95:201` `418..1416 × 549..626`; judul `95:202` `y=497..549` berakhir tepat di atas/tepi atas strip; delapan header kolom masing-masing `218×52` di `y=572..624`:
  - `No` `95:224` `341..559`: **39 px** kiri `Frame 3`, **76 px** kiri kartu, dan **17 px** masuk ke area sidebar (`x<=358`).
  - `Nama Santri` `95:225` `436..654`; `Kelas` `95:203` `636..854`; `Hadir` `95:204` `785..1003`; `Izin` `95:205` `906..1124`; `Sakit` `95:229` `1016..1234`; `Alpha` `95:477` `1137..1355`; `Aksi` `95:206` `1246..1464` (**39 px** kanan `Frame 3`, **49 px** kanan kartu, **24 px** kanan root).
  - Overlap bbox: `No`/`Nama Santri` **123×52**; `Nama Santri`/`Kelas` **18×52**; `Kelas`/`Hadir` **69×52**; `Hadir`/`Izin` **97×52**; `Izin`/`Sakit` **108×52**; `Sakit`/`Alpha` **97×52**; `Alpha`/`Aksi` **109×52**.
- Lima divider tabel (`95:199`, `95:200`, `95:274`, `95:275`, `95:276`) masing-masing 986×2 di `x=1408..2394`, `r5`: keluar kanan kartu `1415` sejauh **979 px**, kanan `Frame 3` `1425` sejauh **969 px**, dan kanan root `1440` sejauh **954 px**. Hanya **32 px** (dari 986 px) yang berada di dalam root dan **7 px** di dalam kartu.
- Baris 1–3 berada di dalam `Frame 3`; baris 4–5 teks dan tombol Detail berada di root, sedangkan latar Detail baris 4–5 (`95:270`/`95:271`) juga di root. Baris 4–5 tidak memiliki latar pill/pembungkus di `Frame 3` selain yang tercatat.
- Baris data dan inkonsistensi:
  - Pitch nomor baris (pusat/awal y `644/715/778/846/911`) → selisih **71/63/68/65 px** vs divider tetap **66 px** (y `692/758/824/890/956`).
  - Lebar sel teks **28–128 px**. x bergeser: Izin `1000–1010`; Alpha `1231–1238`; Hadir `885–888`; Kelas baris 5 `712` vs `692`.
  - Overlap baris 1: `Hadir`/`Izin` **6×33 px**, `Izin`/`Sakit` **24×32 px**; baris 2: `Hadir`/`Izin` **10×33 px**.
  - Latar Detail `74×34` vs teks `56×25`; pusat teks **+6 px** x dari pusat latar; selisih pusat y teks−latar baris 1–5: **−0.5 / −0.5 / −0.5 / +2.5 / +1.5 px**; padding kiri **15 px** dan kanan **3 px**.
  - Teks liar `Detail` `95:221` (`1185..1241 × 642..667`, `#182433`) overlap Alpha `0` `95:481` (`1236..1267 × 644..678`) sebesar **5×23 px (115 px²)** di dalam `Frame 3`; label sah baris 1 adalah `95:220`.
- **Pagination**:
  - 7 posisi kotak `35×33` di `x=769/808/847/886/925/964/1003`, `y=964`, r2 stroke `#000000`; terdapat **8 RECTANGLE** karena `95:255` dan `95:256` duplikat identik di `(769,964)`.
  - Label `1/2/3/.../10` berada di `x=812/851/890/929/969`; `...` `95:268` di `y=964` sedangkan label lain `y=968` (**4 px** lebih naik). Kotak pertama (`769..804`) dan kotak terakhir (`1003..1038`) tidak berisi label.
  - Panah kiri `95:257` `(792,999,18×36)` dan kanan `95:279` `(1010,999,18×36)` berakhir di `y=1035`, keluar root **11 px**; vector `95:258`/`95:280` berada di `y=1026.735..1046.190`, **seluruhnya di bawah root** (maks keluar **22.19 px**) dan keluar frame kanan **7.08 px** / bawah **11.19 px**.

### 7.5 Overlap, overflow, dan clipping

| Node | Fakta geometri |
|---|---|
| `95:141`, `96:679` | Sidebar keluar root 22/20/66; highlight keluar kiri 9; root clip `true` |
| `95:163` vs `96:679` | Label lewat kanan highlight 18 px; pusat y +9.5 px; highlight mulai 5 px di dalam box Kelola Jadwal |
| `95:162` vs `96:679` | Box label Kelola Jadwal (`y638..690`) overlap highlight (`y685..756`) 5 px |
| `95:178`, `95:179` | Frame panah keluar root 8 px; vector keluar frame 9.0465/14.2984 px dan root 17.0465 px |
| `95:149`, `95:143`, `95:144` | Frame logo overlap image 69×59 px; vector overlap image 57.5×53.25 px dan turun 4.25 px di bawah image |
| `95:290`/`95:291`, `95:292`/`95:293`, `95:294`/`95:295` | Frame panah keluar kotak 18/12, 23/11, 16/8 px; vector keluar kotak 27.046/26.298, 32.046/25.298, 25.046/22.298 px |
| `95:193` vs `95:194` | Label `Kelas` overlap `Mata Pelajran` 23×28 px |
| `95:189` vs `95:187`/`95:188` | Frame panah overlap oval 15×48 px; vector menonjol 25 px ke kanan oval; gap frame–judul 3 px |
| `95:198` vs `95:197` | Kartu 535 px melewati bawah `Frame 3` 327 px sebesar 208 px; elemen baris 3 hingga 16 px di bawah `Frame 3` |
| `95:199`, `95:200`, `95:274`–`95:276` | Divider keluar kartu 979 px, `Frame 3` 969 px, root 954 px |
| Header `95:224`–`95:229`, `95:203`–`95:206`, `95:477` | `No` masuk area sidebar 17 px; `Aksi` keluar root 24 px; 7 pasang bbox overlap 18–123×52 px |
| `95:221` vs `95:481` | Overlap 5×23 px (115 px²) di dalam `Frame 3` |
| `95:255`, `95:256` | Dua kotak pagination identik di koordinat sama (769,964) |
| `95:257`/`95:258`, `95:279`/`95:280` | Frame keluar root 11 px bawah; vector seluruhnya di bawah root (maks 22.19 px) dan keluar frame 7.08/11.19 px |
| Sel baris 1–2 | Overlap bbox Hadir/Izin 6×33 (baris 1) dan 10×33 (baris 2); Izin/Sakit 24×32 (baris 1) |
| Latar Detail vs teks Detail | Latar 74×34 vs teks 56×25; pusat x +6 px; pusat y −0.5/−0.5/−0.5/+2.5/+1.5 px |

Overlap/overflow di atas adalah **geometri bounding box dan clipping metadata**, bukan bukti glyph atau aset sudah tampak bertabrakan/terpotong. Verifikasi render tetap diperlukan.

### 7.6 Alignment yang relatif baik

- Oval heading `95:151` (`x=410`) dan kartu filter `95:190` (`x=418`) berada dalam selisih inset kiri **8 px**.
- Divider topbar `95:185` rata dengan tepi sidebar (`358`) dan tepi kanan root (`1440`).
- Kartu filter `95:190` dan kartu tabel `95:198` sama-sama lebar 998 px (x418 vs x417), dengan inset internal yang konsisten di beberapa sisi.
- Kotak search `95:307` dan kartu filter `95:190` sama-sama memiliki sisi kiri di `x=417/418` (selisih 1 px).
- Tujuh posisi kotak pagination berukuran sama `35×33`, jarak horizontal teratur `39 px` di antara 7 posisi.
- Root `clipsContent:true`; `Frame 3` `clipsContent:false`; frame panah topbar, dropdown, heading, dan pagination yang tercatat memakai `clipsContent:true`.

## 8. Temuan Terkonfirmasi dari Metadata (19 Temuan) (G)

Seluruh overlap/overflow di bawah adalah **geometri bounding box dari metadata**, bukan bukti glyph bertabrakan atau tampilan terpotong. Verifikasi render diperlukan sebelum menyatakan dampak visual. Total temuan metadata **Desktop - 17 = 19** (`T-01`–`T-19`); setiap temuan memiliki padanan potensi visual `V-01`–`V-19` di §9.1.

- **Seluruh 10 pola sistemik** yang tercatat di `point.md` dikonfirmasi ada pada frame ini: panah topbar (`T-01`), highlight menu 1.86:1 (`T-02`), sidebar/highlight keluar root (`T-03`), ikon sidebar tidak seragam (`T-04`), hidden fill putih (`T-05`), logo image + frame overlap (`T-06`), topbar tidak sejajar (`T-07`), vector panah melewati frame (`T-08` + bagian pagination `T-10`), divider tabel keluar kartu (`T-09`), serta pagination dengan kotak duplikat/kosong (`T-10`).
- `T-06` memakai koordinat frame ini sendiri (**69×59 px**), berbeda dari angka 69×57 px pada Desktop - 11/13/14/15.
- `T-11`–`T-19` adalah temuan khusus frame `Desktop - 17` (termasuk struktur tabel terpecah, header overlap, filter, teks liar, geometri sel, komposisi tombol, badge heading, dan metadata tipografi).

| ID | Prioritas | Temuan terkonfirmasi | Bukti Node ID dan angka | Dampak / alasan prioritas |
|---|---|---|---|---|
| **T-01** | **P2** | Panah topbar keluar dari frame dan root, sehingga ter-clip. *(pola sistemik; vector overshoot identik)* | Frame `95:178` `1425..1448 × 48..94`, `clipsContent:true`; vector `95:179` absolut `1443.373..1457.046 × 83.439..108.298` 13.673×24.859 `#465362`. Keluar frame **9.0465 px** kanan dan **14.2984 px** bawah; keluar root **17.0465 px** kanan. Seluruh bbox vector di `x>1440`. | Panah berpotensi tidak terlihat/terpotong; P2 karena offset overflow kecil namun mengenai clipping ganda. |
| **T-02** | **P1** | Menu aktif `Laporan` memakai putih di atas highlight teal, kontras 1.86:1, dan tidak sejajar highlight. *(pola sistemik)* | Highlight `96:679` fill `#2dd4c0`, bbox `-9..336 × 685..756`; label `95:163` fill `#ffffff`, bbox `108..354 × 704..756`; ikon `95:171`/`95:172` putih. Kontras putih/`#2dd4c0` = **1.86:1** (gagal 3:1/4.5:1). Label lewat kanan highlight **18 px**, pusat y **+9.5 px** (`730` vs `720.5`); highlight atas `685` menimpa box `95:162` `Kelola Jadwal` (`638..690`) **5 px**. | Teks/ikon aktif berpotensi sulit dibaca; gagal ambang kontras; P1 karena menu aktif utama. |
| **T-03** | **P2** | Sidebar dan highlight keluar dari root. *(pola sistemik)* | Background `95:141` `-22..358 × -20..1090` → keluar kiri **22 px**, atas **20 px**, bawah **66 px**. Highlight `96:679` `-9..336 × 685..756` → keluar kiri **9 px**. Root `clipsContent:true`. | Tepi sidebar/highlight ter-clip; P2 karena area yang keluar adalah bleed dekoratif dan belum tentu mengurangi informasi. |
| **T-04** | **P3** | Ikon dan label menu sidebar tidak membentuk satu kolom/ritme yang seragam. *(pola sistemik)* | Label `95:152`, `95:159`–`95:164` memakai `x=108/110/112` (selisih **4 px**); pitch vertikal `76/69/71/76/66/69 px`. Pusat x ikon `57–65.5` (rentang **8.5 px**); ukuran ikon **29–46 px**; satu ikon vector bebas `95:158` (46×35). | Label dan ikon bergeser sedikit; menu terlihat kurang rapi; P3 karena selisih visual kecil. |
| **T-05** | **P3** | 21 hidden fill `#ffffff` pada wrapper/instance ikon. *(pola sistemik)* | **21 node** memiliki fill `#ffffff` dengan `visible:false`: 19 FRAME (`95:143`, `95:147`, `95:153`, `95:165`, `95:167`, `95:169`, `95:171`, `95:173`, `95:178`, `95:181`, `136:600`, `95:257`, `95:279`, `95:290`, `95:292`, `95:294`, `95:296`, `95:472`, `95:187`) + 2 INSTANCE (`95:142`, `95:180`). Tidak ada node `visible:false`. | Berpotensi menjadi kotak putih saat render/ekspor; kebersihan metadata perlu diverifikasi; P3. |
| **T-06** | **P3** | Area logo memiliki frame dan vector yang overlap dengan image. *(pola sistemik; angka frame ini 69×59 px)* | Image `95:149` `(109,112)` 98×63 fill `IMAGE` (`image 6`); frame `95:143` `(123,116)` 69×69, hidden fill, **berisi 1 child** vector `95:144` `(128.75,121.75)` 57.5×57.5 fill+stroke `#ffffff` sw2. Frame overlap image **69×59 px** (bukan 69×57); vector overlap image **57.5×53.25 px** dan turun **4.25 px** di bawah image. | Berpotensi logo tampak ganda/bergeser; P3 karena area logo dekoratif; isi image belum diketahui. |
| **T-07** | **P3** | Sebaran vertikal topbar tidak seragam. *(pola sistemik)* | Pusat y: tanggal `95:176` **66**; akun `95:177` **65.5**; user topbar `95:180` **57**; lonceng `95:181` **58**; panah `95:178` **71**. Rentang **14 px**. | Topbar tampak tidak sejajar vertikal; P3 karena tidak mengubah isi. |
| **T-08** | **P2** | Vector panah melewati frame induk dengan selisih identik. *(pola sistemik)* | Panah 23×46: `95:179`, `95:291`, `95:293`, `95:295` vs frame **9.0465 px kanan / 14.2984 px bawah**. Panah pagination 18×36: `95:258`, `95:280` vs frame **7.08 px kanan / 11.19 px bawah**. | Vector berpotensi ter-clip; P2 karena berulang pada topbar, dropdown, dan pagination. |
| **T-09** | **P1** | Lima divider tabel berada jauh di luar kartu dan root. *(pola sistemik: divider tabel keluar kartu)* | `95:199` `y=692`, `95:200` `y=758` (di dalam `Frame 3`), `95:274` `y=824`, `95:275` `y=890`, `95:276` `y=956` (di root): semuanya `986×2`, `r5`, `#e9edf0`, `x=1408..2394`. Kartu `95:198` kanan `1415`; `Frame 3` kanan `1425`; root kanan `1440`. Overflow kanan: **979 px** (kartu), **969 px** (`Frame 3`), **954 px** (root). Hanya **32 px** divider di dalam root dan **7 px** di kartu. | Garis berpotensi terpotong root atau memicu overflow horizontal; P1 karena selisih ekstrem. |
| **T-10** | **P1** | Pagination memiliki kotak duplikat, kotak kosong, label bergeser, dan panah keluar root. *(pola sistemik: pagination dengan kotak duplikat/kosong)* | 7 posisi kotak `35×33` di `x=769/808/847/886/925/964/1003`, `y=964`, r2 stroke `#000000`; `95:255`/`95:256` duplikat identik di `(769,964)` (total 8 RECTANGLE). Label `1/2/3/.../10` di `x=812/851/890/929/969`; `...` `95:268` di `y=964` vs label lain `y=968` (**4 px** naik); kotak pertama/terakhir kosong. Panah `95:257` `(792,999,18×36)` dan `95:279` `(1010,999,18×36)` keluar root bawah **11 px**; vector `95:258`/`95:280` seluruhnya di bawah root (maks **22.19 px** keluar) dan keluar frame **7.08 px** kanan / **11.19 px** bawah. | Kontrol pagination berpotensi tampak ganda/kosong, angka tidak sejajar, panah terpotong; P1 karena pagination adalah kontrol navigasi tabel. |
| **T-11** | **P2** | Struktur tabel terpecah antara `Frame 3` dan root; kartu melewati `Frame 3` 208 px. | `Frame 3` `95:197` `(380,472)` 1045×327, `clipsContent:false`, 44 child langsung + 2 vector turunan = 47 subtree; kartu `95:198` lokal `(37,0)` 998×535 → global `417..1415 × 472..1007` (melewati bawah `Frame 3` **208 px**). Baris 1–3 di dalam `Frame 3`; box baris 3 melewati bawah `Frame 3` hingga **16 px**; baris 4–5 (16 teks), latar Detail `95:270`/`95:271`, divider `95:274`–`95:276`, dan pagination di root. | Berpotensi menyulitkan clipping/layout dan tampak tidak konsisten saat frame diubah; P2 karena metadata tetap dapat dirender. |
| **T-12** | **P2** | Bbox delapan header tabel saling overlap, `No` masuk area sidebar, dan `Aksi` keluar root. | Semua header `218×52` di `y=572..624`: `95:224` `No` `x=341..559` (**39 px** kiri `Frame 3`, **76 px** kiri kartu, **17 px** masuk sidebar `x<=358`); `95:225` `Nama Santri` `436..654`; `95:203` `Kelas` `636..854`; `95:204` `Hadir` `785..1003`; `95:205` `Izin` `906..1124`; `95:229` `Sakit` `1016..1234`; `95:477` `Alpha` `1137..1355`; `95:206` `Aksi` `1246..1464` (**39 px** kanan `Frame 3`, **49 px** kanan kartu, **24 px** kanan root). Overlap: No/Nama **123×52**, Nama/Kelas **18×52**, Kelas/Hadir **69×52**, Hadir/Izin **97×52**, Izin/Sakit **108×52**, Sakit/Alpha **97×52**, Alpha/Aksi **109×52**. | Header berpotensi tampak bertabrakan atau terpotong; P2 karena teks masih dapat dibaca jika glyph lebih sempit, namun bbox meluber. |
| **T-13** | **P2** | Label dan nilai filter tidak konsisten posisi/tinggi/lebarnya. | Label `95:193` `Kelas` `(477,266)` 316×28 overlap `95:194` `Mata Pelajran` `(770,266)` 162×28 sebesar **23×28 px**. Offset kiri label ke kotak +4/+1/+4/+9 px; tinggi label 28/28/28/30 px; lebar kotak 262/186/155/180 px; gap 34 px. Offset nilai +15/+14/+17/+24 px; `Ganjil` `95:288` y311 vs nilai lain y312. | Filter berpotensi tampak tidak rapi/bergeser; P2 karena ketidakcocokan berulang pada seluruh baris filter. |
| **T-14** | **P2** | Panah dropdown filter keluar dari kotak input dan frame. | `95:290` `(730,317)` keluar kotak 1 `95:281` (`473..735 × 300..351`) **18 px** kanan / **12 px** bawah; vector `95:291` keluar kotak **27.046/26.298 px**. `95:292` `(955,316)` keluar kotak 2 `95:282` (`769..955`) **23 px** kanan / **11 px** bawah; vector `95:293` keluar kotak **32.046/25.298 px**. `95:294` `(1351,313)` keluar kotak 4 `95:284` (`1178..1358`) **16 px** kanan / **8 px** bawah; vector `95:295` keluar kotak **25.046/22.298 px**. Setiap vector juga keluar frame **9.0465 px** kanan / **14.2984 px** bawah. Kalender `95:296` `(1107,310,30×30)` pas di kotak 3 `95:283` (margin kanan 7, atas 10, bawah 11). | Panah berpotensi tampak menempel/keluar input atau terpotong; P2 karena field masih terbaca. |
| **T-15** | **P1** | Teks `Detail` liar berada di dalam `Frame 3` dan overlap dengan Alpha `0` baris 1. | Teks `95:221` `(1185,642)` 56×25, `#182433`; overlap Alpha `0` `95:481` `(1236,644)` 31×34 sebesar **5×23 px (115 px²)**. Teks liar adalah label `Detail` ke-6 di luar lima tombol sah; label sah baris 1 adalah `95:220`. | Teks liar berpotensi tampak dobel/bertabrakan di area data baris 1; P1 karena tabrakan langsung pada data utama. |
| **T-16** | **P2** | Geometri sel tabel dan tombol Detail tidak konsisten; sebagian baris berada di root. | Pitch No y `644/715/778/846/911` → **71/63/68/65 px** vs divider tetap **66 px**. Lebar sel **28–128 px**; x bergeser (Izin `1000–1010`, Alpha `1231–1238`, Hadir `885–888`, Kelas baris 5 `712` vs `692`). Overlap baris 1 `Hadir/Izin` **6×33 px**, `Izin/Sakit` **24×32 px**; baris 2 `Hadir/Izin` **10×33 px**. Latar Detail `74×34` vs teks `56×25`; pusat teks **+6 px** x dari pusat latar; selisih pusat y **−0.5/−0.5/−0.5/+2.5/+1.5 px** baris 1–5; padding kiri 15/kanan 3 px. Baris 4–5 teks/tombol Detail di root; latar `95:270`/`95:271` di root. | Baris berpotensi tampak tidak sejajar; P2 karena terjadi di seluruh tabel data. |
| **T-17** | **P3** | Komposisi ikon/teks tombol Tampilkan dan Export tidak konsisten. | Tampilkan `95:191` center `(1263.5,430.5)`, vector `95:289` center `(1200,434)` → **3.5 px** di bawah; teks `95:192` **+28.5 px** x; union vector+teks center y **+3 px**. Export `136:596` center `(1268.5,509)`, teks `136:598` **+31.5 px** x; frame ikon `136:600`+teks center x `1266` (−2.5 px dari tombol); vector terlihat+teks center `1269.984` (+1.48 px). Tinggi tombol **57/54 px** vs input **51 px**. | Tombol berpotensi tampak tidak seimbang; P3 karena tombol tetap terbaca dan berfungsi. |
| **T-18** | **P3** | Badge panah heading overlap oval dan terlalu dekat dengan judul. | Oval `95:151` `(410,144)` 78×71 r99 `#e5f4f1` opacity 0.99; frame panah `95:187` `(473,156)` 48×48 overlap oval **15×48 px**; vector `95:188` `(481,166)` 32×28 stroke `#0c6b53` sw4 hanya **7 px** di dalam oval secara horizontal dan menonjol **25 px** ke kanan; frame berakhir `x=521`, berjarak **3 px** dari heading `95:189` mulai `x=524`; pusat y oval/judul sama-sama **179.5**. | Komposisi ikon heading berpotensi tampak menumpuk oval/menempel judul; P3 karena tidak mengganggu data. |
| **T-19** | **P3** | Metadata tipografi tidak lengkap/tidak seragam. | `fontSize` tidak dikembalikan untuk `95:146`, `95:177`, `95:189` (3 teks). `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan untuk seluruh **78 teks**. `lineHeight`: `AUTO` 69 vs `PIXELS 28` 9. `textAutoResize`: `HEIGHT` 9 vs `NONE` 69; `95:196` ber-`NONE` meski `lineHeight: PIXELS 28`. | Menghambat verifikasi paritas tipografi dan alignment; P3 karena bukan temuan visual langsung. |

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (19 Potensi) (H)

> Seluruh butir di bawah ini adalah potensi berdasarkan metadata/geometri bounding box, **bukan** hasil inspeksi render visual. Bounding box teks adalah line box, bukan batas glyph; overflow geometri tidak otomatis membuktikan teks/glyph terpotong atau bertabrakan. Semua **19 potensi** berstatus **belum diverifikasi render**.

| ID | Padanan | Prioritas | Potensi masalah visual | Bukti/rujukan | Belum terverifikasi karena |
|---|---|---|---|---|---|
| **V-01** | T-01 | **P2** | Panah topbar tampak terpotong/hilang karena frame dan vector keluar dari root/frame induk. | `95:178` keluar root 8 px; `95:179` keluar frame 9.0465/14.2984 px dan root 17.0465 px; clip true. | Render clipping/piksel belum diperiksa. |
| **V-02** | T-02 | **P1** | Label/ikon `Laporan` pada highlight teal tampak pudar dan highlight tidak melingkupi label dengan pas. | Putih/`#2dd4c0` = **1.86:1**; label lewat kanan highlight 18 px; pusat y +9.5 px; highlight menimpa box Kelola Jadwal 5 px. | Posisi glyph dan render aktual belum diperiksa. |
| **V-03** | T-03 | **P2** | Tepi kiri sidebar/highlight terpotong oleh root. | `95:141` keluar 22/20/66 px; `96:679` keluar 9 px; root clip true. | Bleed mungkin disengaja; render belum dilihat. |
| **V-04** | T-04 | **P3** | Label menu bergeser 2–4 px, pitch antarmenu tidak seragam, dan pusat ikon bergeser hingga 8.5 px. | x `108/110/112`; pitch `76/69/71/76/66/69`; pusat ikon `57–65.5`; ukuran ikon 29–46 px; vector bebas `95:158`. | Kesejajaran optis dan glyph aktual belum diperiksa. |
| **V-05** | T-05 | **P3** | 21 hidden fill putih berpotensi menjadi kotak putih saat render/ekspor. | 21 node fill `#ffffff` `visible:false` (19 FRAME + 2 INSTANCE). | Perilaku renderer terhadap fill `visible:false` belum diuji. |
| **V-06** | T-06 | **P3** | Logo dapat tampak ganda/bergeser karena frame dan vector overlap image. | Frame `95:143` overlap image `95:149` **69×59 px**; vector `95:144` overlap image **57.5×53.25 px** dan turun 4.25 px; frame berisi 1 child. | Isi `image 6` dan komposisi logo aktual belum dapat dipastikan. |
| **V-07** | T-07 | **P3** | Item topbar tampak tidak sejajar vertikal; panah paling rendah. | Pusat y `57..71`, rentang 14 px. | Persepsi optis dan render aktual belum diperiksa. |
| **V-08** | T-08 | **P2** | Vector panah tampak keluar/terpotong oleh frame induk pada topbar, dropdown, dan pagination. | Overshoot frame identik 9.0465/14.2984 px (panah 23×46) dan 7.08/11.19 px (panah 18×36). | Render clipping/vector belum diperiksa. |
| **V-09** | T-09 | **P1** | Divider tabel tampak sebagai garis panjang di luar kartu atau terpotong root. | 5 divider `x=1408..2394`; keluar kartu 979 px, `Frame 3` 969 px, root 954 px; hanya 32 px di root / 7 px di kartu. | Render clipping/garis aktual belum diperiksa. |
| **V-10** | T-10 | **P1** | Pagination tampak ganda/kosong, angka tidak sejajar, dan panah terpotong. | `95:255`/`95:256` duplikat; kotak pertama/terakhir kosong; `...` 4 px naik; panah keluar root 11 px; vector seluruhnya di bawah root (maks 22.19 px). | Render kontrol pagination dan glyph belum diperiksa. |
| **V-11** | T-11 | **P2** | Tabel tampak terpecah dan kartu melewati `Frame 3`, sehingga clipping/layout berpotensi tidak konsisten. | Kartu 535 px vs `Frame 3` 327 px, melewati 208 px; box baris 3 melewati 16 px; baris 4–5 dan pagination di root. | Perilaku render dan tujuan struktur belum dipastikan. |
| **V-12** | T-12 | **P2** | Header tabel tampak bertabrakan; `No` masuk area sidebar dan `Aksi` keluar root. | `No` `x=341..559` (17 px masuk sidebar; 39 px kiri `Frame 3`/76 px kiri kartu); `Aksi` `x=1246..1464` (39 px kanan `Frame 3`/24 px kanan root); overlap bbox 18–123×52 px. **Tumpang tindih dengan sidebar belum terverifikasi visual.** | Posisi glyph/alignment dan render clipping belum diperiksa. |
| **V-13** | T-13 | **P2** | Filter tampak tidak rata: label overlap, nilai bergeser, tinggi/lebar input tidak konsisten. | Label overlap 23×28 px; offset label +4/+1/+4/+9; tinggi 28/28/28/30; offset nilai +15/+14/+17/+24; `Ganjil` y311 vs 312; lebar kotak 262/186/155/180. | Alignment glyph dan persepsi optis belum diperiksa. |
| **V-14** | T-14 | **P2** | Panah dropdown tampak keluar dari kotak input atau terpotong frame. | Frame keluar kotak 18/12, 23/11, 16/8 px; vector keluar kotak hingga 32.046 px; vector keluar frame 9.0465/14.2984 px. | Clipping dan posisi glyph panah belum dilihat. |
| **V-15** | T-15 | **P1** | Teks `Detail` liar dapat tampak dobel/bertabrakan dengan Alpha `0` di baris 1. | `95:221` overlap `95:481` **5×23 px** di dalam `Frame 3`; label ke-6 di luar 5 tombol; label sah baris 1 `95:220`. | Urutan layer dan render glyph belum diperiksa. |
| **V-16** | T-16 | **P2** | Baris tabel tampak tidak sejajar; sel/ tombol Detail tidak konsisten dan sebagian baris di root. | Pitch No 71/63/68/65 vs divider 66; lebar sel 28–128 px; x bergeser Izin 1000–1010/Alpha 1231–1238/Hadir 885–888/Kelas 712 vs 692; overlap sel baris 1–2; latar Detail 74×34 vs teks 56×25, pusat +6 px x dan selisih pusat y −0.5..+2.5 px. | Posisi glyph dan render baris belum diperiksa. |
| **V-17** | T-17 | **P3** | Ikon dan teks tombol Tampilkan/Export tampak tidak seimbang. | Tampilkan vector +3.5 px bawah, teks +28.5 px x, union +3 px y; Export teks +31.5 px x, frame ikon+teks −2.5 px, vector+teks +1.48 px; tinggi 57/54 vs input 51 px. | Keseimbangan optis dan render tombol belum diperiksa. |
| **V-18** | T-18 | **P3** | Badge panah heading tampak menumpuk oval dan terlalu dekat judul. | Frame overlap oval 15×48 px; vector hanya 7 px di dalam oval dan menonjol 25 px; gap frame–judul 3 px; opacity oval 0.99. | Render komposisi/ikon belum diperiksa. |
| **V-19** | T-19 | **P3** | Paritas tipografi dan alignment sulit diverifikasi; beberapa teks berukuran tidak diketahui. | fontSize hilang 3 teks (`95:146`, `95:177`, `95:189`); alignment 78 teks tidak dikembalikan; lineHeight AUTO 69/PIXELS 28 9; textAutoResize HEIGHT 9/NONE 69; `95:196` NONE meski PIXELS 28. | Font metrics, glyph bounds, dan render belum tersedia. |

### 9.2 Perlu Konfirmasi Konten (6 Butir: J.1–J.6) (J)

#### J.1 Tanggal dan hari

- Teks tanggal topbar `95:176` berisi `Kamis, 15 Oktober  2026` dengan **dua spasi** antara `Oktober` dan `2026`.
- Berdasarkan kalender 2026, **15 Oktober 2026 memang jatuh pada hari Kamis**, jadi nama hari cocok. Tanggal audit dilakukan 21 Desember 2026; tanggal pada desain adalah data statis dan tidak harus sama dengan tanggal audit.
- Konfirmasi: apakah spasi ganda disengaja, dan apakah tanggal harus statis atau mengikuti tanggal aktual.

#### J.2 Copy dan typo

- Label filter `95:194` menulis **`Mata Pelajran`** (typo; seharusnya `Mata Pelajaran`), sedangkan menu sidebar `95:160` sudah menulis `Mata Pelajaran`.
- Menu `95:161` menulis **`Kelola kelas`** dengan huruf `k` kecil.
- Heading `95:189` mengulang `Absensi Santri` (`Absensi Santri` / `Kelola Absensi Santri TQA Darussalam`), dan judul tabel `95:202` juga `Daftar Absensi Santri`; perlu konfirmasi apakah pengulangan ini disengaja.
- Campur bahasa: `Export` (`136:598`) vs `Tampilkan` (`95:192`), `Dashboard`/`Kelola User` di antara label Indonesia.
- `Cari Nama Santri...` (`95:475`) memakai tiga titik; `Mubtad’i` (`95:252`) memakai apostrof miring.
- Tidak ditemukan spasi awal/akhir/trailing pada seluruh teks; hanya tanggal `95:176` yang memiliki spasi ganda.

#### J.3 Duplikasi data

- `Welly Zahra` muncul **5 kali** (baris 1–5, semua nama sama).
- `Mutawassit A` muncul **4 kali** (baris 1–4) ditambah sekali sebagai nilai filter `95:285`; baris 5 memakai `Mubtad’i`.
- Teks akun `Admin` / `wellyzahra@gmail.com` identik di sidebar `95:146` dan topbar `95:177`.
- Teks `Detail` muncul **6 kali**: 5 tombol sah (satu per baris) + 1 teks liar `95:221`.
- Nilai kolom: Hadir `15/16/14/16/16`; Izin `1/0/1/0/0`; Sakit `0/0/0/0/0`; Alpha `0/0/1/0/0`. Jumlah Hadir+Izin+Sakit+Alpha tiap baris konsisten **16**.
- Konfirmasi apakah data ini dummy dan apakah duplikasi nama/kelas/akun disengaja.

#### J.4 Pagination vs jumlah data

- Label pagination `1, 2, 3, ..., 10` menyiratkan **10 halaman**, sedangkan tabel hanya menampilkan **5 baris data**.
- Terdapat 8 kotak pada 7 posisi karena `95:255`/`95:256` duplikat di `(769,964)`; kotak pertama dan terakhir kosong; tidak ada state halaman aktif.
- Konfirmasi jumlah halaman, jumlah baris per halaman, perilaku panah, dan apakah data dummy/50 baris.

#### J.5 State UI dan relasi halaman

- Yang tersedia hanya **state statis default**: filter terisi (`Mutawassit A`, `Tahsin`, `2026`, `Ganjil`), search hanya placeholder `Cari Nama Santri...`, tombol `Tampilkan`/`Export`, 5 tombol `Detail`, dan pagination.
- Tidak ditemukan modal, dropdown terbuka, loading, error, empty state, atau node `visible:false`. Highlight sidebar berada pada menu `Laporan` (`96:679`/`95:163`), bukan menu khusus `Absensi Santri`.
- Rujukan silang: halaman ini adalah tujuan kartu **`ABSENSI SANTRI`** di hub Laporan **Desktop - 14** dan **kembaran struktur** **Desktop - 16** (filter + tabel + pagination). Konfirmasi apakah highlight `Laporan` memang disengaja sebagai induk modul dan state UI apa yang perlu dirancang untuk filter, `Tampilkan`, `Export`, `Detail`, serta pagination.

#### J.6 Ruang kosong

- Kartu tabel `95:198` berakhir di `y=1007` → sisa **17 px** di bawah root `1024`.
- Kotak search `95:307` berakhir di `x=1033`, sedangkan placeholder `95:475` berakhir di `x=676` → ruang kosong **357 px** di dalam kotak search.
- Sidebar `95:141` sampai `y=1090`, melampaui root dan terpotong; ruang kosong/bleed ini perlu dikonfirmasi apakah disengaja.

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

### 10.1 Kendala pembacaan FigCraft

- **0 node unik gagal diperoleh**: seluruh **170 node** berhasil dibaca dan dihitung.
- Pembacaan dilakukan per node melalui `nodes(method: "get")`; `ping` terhubung dengan latensi **4 ms** pada channel `design-1`.
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel yang dilakukan; seluruh kesimpulan visual masih berupa potensi berdasarkan metadata.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, anti-aliasing, clipping piksel, posisi glyph, ketebalan shadow, dan hasil blend opacity belum diperiksa.
2. **Text alignment dan glyph**: `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan untuk seluruh **78 TEXT**; batas glyph, font metrics, actual text width, dan line-break aktual tidak tersedia.
3. **Metadata font tidak lengkap**: `fontSize` tidak dikembalikan untuk `95:146`, `95:177`, dan `95:189`.
4. **`textAutoResize` — rincian 78 teks**:
   - **`HEIGHT` = 9 ID**: `95:189`, `95:193`, `95:194`, `95:195`, `95:285`, `95:286`, `95:287`, `95:288`, `136:598`.
   - **`NONE` = 69 ID**:
     - Sidebar (9): `95:145`, `95:146`, `95:152`, `95:159`, `95:160`, `95:161`, `95:162`, `95:163`, `95:164`.
     - Topbar (2): `95:176`, `95:177`.
     - Filter/search (3): `95:192`, `95:196`, `95:475`.
     - Tabel non-baris (9): `95:202`, `95:203`, `95:204`, `95:205`, `95:206`, `95:224`, `95:225`, `95:229`, `95:477`.
     - Baris 1–3 + teks liar (25): `95:210`, `95:211`, `95:212`, `95:213`, `95:214`, `95:215`, `95:216`, `95:217`, `95:218`, `95:219`, `95:220`, `95:221`, `95:222`, `95:223`, `95:226`, `95:238`, `95:239`, `95:479`, `95:481`, `95:483`, `95:485`, `95:493`, `95:495`, `95:497`, `95:499`.
     - Baris 4–5 (16): `95:249`, `95:250`, `95:252`, `95:253`, `95:254`, `95:272`, `95:273`, `95:277`, `95:278`, `95:487`, `95:489`, `95:491`, `95:501`, `95:503`, `95:505`, `95:507`.
     - Pagination (5): `95:265`, `95:266`, `95:267`, `95:268`, `95:269`.
   - Jumlah: **9 + 69 = 78 teks**. `95:196` tercatat `NONE` meski `lineHeight: PIXELS 28`.
5. **Prototype/interaksi**: `reactions`, tujuan navigasi, link, keyboard focus, state hover/focus/disabled/loading/error, dan perilaku tombol `Tampilkan`/`Export`/`Detail`/pagination tidak dikembalikan.
6. **Auto Layout dan constraints**: `layoutMode`, padding, `itemSpacing`, alignment sumbu, dan responsive constraints/breakpoints tidak dikembalikan untuk node mana pun.
7. **Komponen**: `componentId`/`mainComponent`, nama komponen sumber, overrides, dan properti instance untuk `95:142`/`95:180` tidak dikembalikan.
8. **Design token/style**: tidak ada `boundVariables` atau referensi style yang dikembalikan; kepatuhan design system tidak dapat diverifikasi menyeluruh.
9. **Isi aset gambar**: konten/piksel `95:149` (`image 6`, fill `IMAGE`) tidak dapat dibaca; bentuk logo sebenarnya tidak diketahui.
10. **Batas visual fill tersembunyi**: status **21 hidden fill** `#ffffff` diketahui dari metadata, tetapi apakah benar-benar tidak tampil di semua renderer/ekspor belum diuji.
11. **Opacity/blendMode/strokeAlign**: opacity non-1 yang tercatat hanya `95:151` (0.99) dan `95:298` (0.2); `blendMode`, `strokeAlign`, dan path vektor tidak dirinci.
12. **Makna data dan status desain**: apakah data absensi final/dummy, apakah spasi ganda/typo disengaja, dan apakah susunan saat ini draft atau final tidak dapat dipastikan.
13. **Halaman/frame lain**: hanya `Desktop - 17` (`95:140`) yang diaudit; rujukan silang ke hub Laporan `Desktop - 14` dan kembaran struktur `Desktop - 16` diambil dari dokumentasi audit sebelumnya, bukan pembacaan ulang pada audit ini.

---

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **170 node** (1 root + 91 child langsung + 78 internal); **78 node `TEXT`**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **19** (`T-01`–`T-19`; P1 = 4, P2 = 8, P3 = 7).
- **Potensi masalah visual belum diverifikasi**: **19** (`V-01`–`V-19`; P1 = 4, P2 = 8, P3 = 7).
- **Total temuan + potensi visual**: **38**.
- **Perlu konfirmasi konten**: **6 butir/subbagian** (`J.1`–`J.6`, lihat §9.2, tidak termasuk 19 potensi visual).
- **Total butir audit**: **44** (19 temuan metadata + 19 potensi visual + 6 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan metadata yang terbukti kritis/blocking. |
| **P1** | 4 (`T-02`, `T-09`, `T-10`, `T-15`) | 4 (`V-02`, `V-09`, `V-10`, `V-15`) | 8 | Kontras/alignment menu aktif, divider keluar kartu, pagination ganda/kosong, teks Detail liar. |
| **P2** | 8 (`T-01`, `T-03`, `T-08`, `T-11`, `T-12`, `T-13`, `T-14`, `T-16`) | 8 (`V-01`, `V-03`, `V-08`, `V-11`, `V-12`, `V-13`, `V-14`, `V-16`) | 16 | Panah topbar/vector, bleed sidebar, struktur tabel, header, filter, panah dropdown, baris/sel tabel. |
| **P3** | 7 (`T-04`, `T-05`, `T-06`, `T-07`, `T-17`, `T-18`, `T-19`) | 7 (`V-04`, `V-05`, `V-06`, `V-07`, `V-17`, `V-18`, `V-19`) | 14 | Ikon sidebar, hidden fill, logo, topbar vertikal, komposisi tombol, badge heading, metadata tipografi. |
| **Total** | **19** | **19** | **38** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** — ambil screenshot/ekspor `Desktop - 17` untuk memeriksa keterbacaan menu `Laporan` (`T-02`), divider tabel (`T-09`), pagination (`T-10`), dan teks `Detail` liar (`T-15`).
2. **Perbaiki kontras dan geometri menu aktif (P1)** — ganti warna teks/ikon `95:163`/`95:171`/`95:172` atau highlight `96:679` agar mencapai ambang kontras; selaraskan label dengan highlight.
3. **Perbaiki divider tabel (P1)** — pendekkan `95:199`, `95:200`, `95:274`–`95:276` agar berada di dalam kartu dan root, lalu verifikasi clipping.
4. **Hapus/relokasi teks liar `Detail` (P1)** — hapus `95:221` atau pindahkan ke tombol Detail baris 1 agar tidak overlap Alpha `95:481`.
5. **Desain ulang pagination (P1)** — hilangkan duplikat `95:255`/`95:256`, isi kotak pertama/terakhir sesuai pola, sejajarkan label, dan pindahkan panah/vector ke dalam root.
6. **Rapikan struktur tabel (P2)** — satukan baris 4–5 dan seluruh elemen tabel ke dalam satu container, selaraskan header (`T-12`), dan perbaiki posisi baris/sel (`T-16`).
7. **Rapikan filter dan search (P2)** — pisahkan label `Kelas`/`Mata Pelajran` yang overlap, samakan offset label/nilai, posisikan panah dropdown di dalam input (`T-13`, `T-14`), dan perbaiki tombol Tampilkan (`T-17`).
8. **Rapikan sidebar, logo, dan topbar (P2/P3)** — evaluasi bleed sidebar/highlight (`T-03`), seragamkan ikon/label (`T-04`), sejajarkan topbar (`T-07`), dan periksa area logo (`T-06`).
9. **Uji hidden fill dan styling (P3)** — uji perilaku 21 hidden fill `#ffffff` (`T-05`) dan konsistensi badge heading (`T-18`).
10. **Konfirmasi konten (6 butir J.1–J.6)** — selesaikan pertanyaan §9.2 sebelum desain dijadikan acuan final implementasi.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** — seluruh **170 node** (1 root + 91 child langsung + 78 internal) berhasil dibaca; identitas frame, fungsi halaman, hierarki, **78 teks**, warna, properti visual, geometri, dan kontras terhitung telah didokumentasikan. Total temuan metadata **19** (`T-01`–`T-19`).
- **Audit visual: belum lengkap** — belum ada pemeriksaan screenshot/render, sehingga **19 potensi visual** (`V-01`–`V-19`) serta dampak tampilan dari temuan `T-*` tetap berstatus potensi. Diperlukan verifikasi visual, terutama kelompok P1, sebelum desain dijadikan acuan final penyelarasan website.
- **Konten**: terdapat **6 butir** yang perlu konfirmasi konten (`J.1`–`J.6`, §9.2).
- **Hubungan halaman**: halaman ini adalah tujuan kartu `ABSENSI SANTRI` di hub Laporan **Desktop - 14** dan kembaran struktur **Desktop - 16**; status hipotesis “halaman detail dari tombol Desktop - 16” tidak didukung data.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-17.md`.











