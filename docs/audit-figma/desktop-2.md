# Audit Desain Figma — Dashboard Admin (`Desktop - 2`)

> Dokumentasi hasil audit read-only menggunakan FigCraft (channel `design-1`).
> File Figma: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 2** (`13:110`) · Tanggal audit: 2026-12-20.
> Tidak ada perubahan yang dilakukan pada desain Figma maupun file proyek.
> Data diambil dengan `nodes(method: "get")` dan `nodes(method: "get_batch")` per kelompok layer.

## 1. Identitas Frame

| Atribut | Nilai |
|---|---|
| Nama | `Desktop - 2` |
| Node ID | `13:110` |
| Tipe | `FRAME` |
| Posisi di page | x = 1863, y = 277 |
| Ukuran | 1440 × 1024 px |
| Fill | `#f9fafc` |
| Corner radius | 0 |
| Clips content | `true` |
| Jumlah child langsung | **66 node** |
| Total node teks | 47 (38 di root frame + 9 di dalam `Group 36`) |

## 2. Fungsi Halaman

Berdasarkan elemen yang ditemukan, frame ini adalah **Dashboard Admin Sistem TQA Darussalam**:

- Menampilkan identitas admin yang login (`Admin / wellyzahra@gmail.com`) di sidebar dan topbar.
- Menampilkan tanggal hari ini (`Kamis, 15 Oktober 2026`), ikon notifikasi (lonceng), dan menu profil (ikon user + panah).
- Menampilkan **4 kartu ringkasan**:
  - Total Santri = **92**
  - Total Guru = **6**
  - Total Kelas = **4**
  - Mata pelajaran = **3**
- Menampilkan panel **Jadwal Hari ini** berisi tabel jadwal dengan kolom Waktu, Kelas, Mata Pelajaran, Guru, dan Status.
- Sidebar menyediakan navigasi: Dashboard (aktif), Kelola User, Mata Pelajaran, Kelola kelas, Kelola Jadwal, Laporan, dan Logout.

## 3. Struktur Layout dan Hierarki Parent-Child

### 3.1 Fakta Struktur Layer (Figma)

- Root `Desktop - 2` (`13:110`) memiliki **66 child langsung** yang sebagian besar berada datar di root frame, kecuali satu grup sidebar:
  - `Group 36` (`602:125`, GROUP, bounds x=-22, y=-20, 1462×1110) → 1 child:
    - `Group 35` (`602:122`, GROUP) → **23 child** (background sidebar, ikon, teks menu, garis horizontal topbar).
- **Sidebar** secara layer berada di dalam `Group 36 → Group 35`, bukan langsung di bawah root frame.
- **Elemen topbar** (tanggal, lonceng, ikon user, teks admin, panah) berada **langsung di root frame**, tidak dibungkus container topbar.
- **Kartu statistik, panel jadwal, badge status, baris tabel, dan divider** juga berada langsung di root frame tanpa auto-layout/container.

### 3.2 Pengelompokan Konseptual (hasil analisis, bukan struktur layer)

1. **Sidebar kiri** (±x -22 s/d 358): background hijau `#0c6b53`, logo + nama sistem, identitas admin, ikon hamburger, 6 item navigasi, 1 item logout.
2. **Topbar** (area x 358–1440, tinggi ±115): tanggal di kiri (x 393), lonceng + avatar + nama admin + panah di kanan (x 1010–1448), dipisahkan garis horizontal `Rectangle 128` (`15:395`) di y=115.
3. **Header konten** (x 389–1440, y ±125–199): ikon dashboard bulat (duplikat) + judul "Dashboard Admin / Selamat datang, Admin...".
4. **Baris 4 kartu ringkasan** (y 247–398): empat kartu 243×151 px.
5. **Panel tabel "Jadwal Hari ini"** (x 389, y 458, 1011×501): judul, tautan "Lihat Semua" + panah, header tabel, 4 baris data, 6 garis pemisah, dan badge status.

### 3.3 Pohon Hirarki

```text
Desktop - 2 (13:110, FRAME 1440×1024)
├─ Group 36 (602:125)
│  └─ Group 35 (602:122) — 23 child
│     ├─ Rectangle 104 (13:111)  — background sidebar #0c6b53
│     ├─ lucide:text-align-justify (13:125) — ikon hamburger
│     ├─ icon-park-solid:round (13:113) — ikon bulat logo
│     ├─ image 6 (13:128) — logo gambar
│     ├─ TQA Darussalam (13:130)
│     ├─ qlementine-icons:user-16 (13:144, INSTANCE)
│     ├─ Admin\nwellyzahra@gmail.com (13:148)
│     ├─ Rectangle 18 (13:153) — highlight menu aktif
│     ├─ boxicons:dashboard-alt-filled (13:132) + Dashboard (13:115)
│     ├─ Vector (13:138) + Kelola User (13:117)
│     ├─ eos-icons:storage-class (15:179) + Mata Pelajaran (15:165)
│     ├─ fluent:conference-room-24-filled (15:181) + Kelola kelas (15:167)
│     ├─ ant-design:schedule-filled (15:187) + Kelola Jadwal (15:169)
│     ├─ fluent-mdl2:c-r-m-report (15:189) + Laporan (15:171)
│     ├─ basil:logout-solid (15:193) + Logout (15:175)
│     └─ Rectangle 128 (15:395) — garis pemisah topbar
├─ [Topbar — langsung di root]
│  ├─ Kamis, 15 Oktober 2026 (17:536)
│  ├─ akar-icons:bell (15:397)
│  ├─ qlementine-icons:user-16 (15:404, INSTANCE)
│  ├─ Admin\nwellyzahra@gmail.com (15:408)
│  └─ weui:arrow-outlined (15:401)
├─ [Header konten]
│  ├─ icon-park-solid:round (24:85) dan (24:90) — duplikat
│  └─ Dashboard Admin\nSelamat datang, Admin... (15:413)
├─ [4 Kartu statistik]
│  ├─ Rectangle 127 (15:393) + icon-park-solid:round (15:410) + Total Santri (15:415) + 92 (15:417)
│  ├─ Rectangle 129 (16:427) + icon-park-solid:round (16:433) + Total Guru (16:438) + 6 (16:440)
│  ├─ Rectangle 130 (16:429) + icon-park-solid:round (16:442) + Total Kelas (16:447) + 4 (16:449)
│  ├─ Rectangle 131 (16:431) + icon-park-solid:round (16:451) + Mata pelajaran (16:456) + 3 (16:458)
│  └─ fluent:conference-room-24-filled (16:462) — frame ikon stray di y=417
├─ [Panel Jadwal]
│  ├─ Rectangle 132 (16:468) — kartu panel
│  ├─ Jadwal Hari ini (16:475)
│  ├─ Lihat Semua (17:485) + weui:arrow-outlined (17:538)
│  ├─ Rectangle 143 (24:73) — highlight baris header
│  ├─ Header: Waktu (17:487), Kelas (17:489), Mata Pelajaran (17:491), Guru (17:493), Status (17:495)
│  ├─ Divider: 16:473, 16:477, 16:479, 16:481, 17:483, 17:541
│  ├─ Baris 1: 17:497, 17:503, 17:510, 993:142 + badge 17:528 + status 17:522
│  ├─ Baris 2: 17:499, 17:505, 17:512, 993:148 + badge 17:532 + status 17:526
│  ├─ Baris 3: 17:501, 17:508, 17:514, 993:146 + badge 17:534 + status 17:524
│  └─ Baris 4: 17:543, 17:545, 17:547, 993:144 + badge 17:551 + status 17:553
```

## 4. Identitas Visual

### 4.1 Tipografi

Semua node teks yang mengembalikan data font menggunakan **Poppins**. Line height seluruh teks yang terbaca: `AUTO`.

| Penggunaan | Node | Style | Ukuran |
|---|---|---|---|
| Nama sistem sidebar | `13:130` | Poppins SemiBold | 25 px |
| Menu sidebar | `13:115`, `13:117`, `15:165`, `15:167`, `15:169`, `15:171`, `15:175` | Poppins SemiBold | 21 px |
| Tanggal topbar | `17:536` | Poppins SemiBold | 24 px |
| Judul "Jadwal Hari ini" | `16:475` | Poppins Bold | 25 px |
| Tautan "Lihat Semua" | `17:485` | Poppins SemiBold | 17 px |
| Header tabel | `17:487`–`17:495` | Poppins Bold | 19 px |
| Label kartu | `15:415`, `16:438`, `16:447`, `16:456` | Poppins SemiBold | 18 px |
| Angka kartu | `15:417`, `16:440`, `16:449`, `16:458` | Poppins Bold | 32 px |
| Isi tabel & status | `17:497`, `993:*`, `17:522`, dll. | Poppins SemiBold | 18 px |
| Admin sidebar & topbar | `13:148`, `15:408` | Poppins SemiBold | tidak dikembalikan tool |
| Judul sambutan | `15:413` | tidak dikembalikan tool | tidak dikembalikan tool |

### 4.2 Palet Warna

| Peran | Warna |
|---|---|
| Background frame | `#f9fafc` |
| Background sidebar | `#0c6b53` |
| Highlight menu aktif sidebar | `#2dd4c0` (radius 5) |
| Teks putih sidebar/aktif | `#ffffff` |
| Teks utama gelap | `#182433` |
| Teks header tabel | `#0c6b53` |
| Garis pemisah topbar | `#dce2e7` |
| Divider tabel/kartu | `#e9edf0` |
| Background kartu | `#ffffff` |
| Background lingkaran ikon | `#e5f4f1` |
| Glyph ikon kartu & avatar | `#0c6b53` |
| Ikon lonceng/panah | `#465362` |
| Highlight baris header tabel | `#f1f7f5` |
| Badge "Berlangsung" | bg `#e6f8ec`, teks `#096147` |
| Badge "Akan Datang" | bg `#fef3c7`, teks `#fbbc05` |
| Badge "Selesai" | bg `#eef1f4`, teks `#465362` |

### 4.3 Radius, Border, Efek

- **Kartu statistik & panel jadwal:** radius **10 px**, fill `#ffffff`, **tanpa stroke**, efek **DROP_SHADOW** radius 4, warna `#61b55c80`, opacity 0.5, offset (0, 4).
- **Badge status:** radius **5 px**, tanpa stroke.
- **Highlight menu aktif sidebar:** radius **5 px**.
- **Background sidebar:** radius **5 px**.
- **Divider tabel:** tinggi 2 px; `16:473` & `16:477` radius 0, sedangkan `16:479`, `16:481`, `17:483`, `17:541` radius 5.
- **Ikon:** FRAME/INSTANCE dengan fill tidak terlihat (`visible: false`), vektor di dalamnya berwarna sesuai tabel palet di atas.

## 5. Inventaris Komponen

### 5.1 Di dalam `Group 36 → Group 35` (Sidebar)

| Node ID | Nama | Tipe | Ukuran | Keterangan |
|---|---|---|---|---|
| `13:111` | Rectangle 104 | RECTANGLE | 380×1110 | Background sidebar `#0c6b53` |
| `13:125` | lucide:text-align-justify | FRAME | 54×54 | Ikon menu hamburger |
| `13:113` | icon-park-solid:round | FRAME | 69×69 | Ikon bulat logo (1 vector putih) |
| `13:128` | image 6 | RECTANGLE (IMAGE) | 98×63 | Logo gambar |
| `13:144` | qlementine-icons:user-16 | **INSTANCE** | 61×55 | Ikon user (2 vector putih) |
| `13:153` | Rectangle 18 | RECTANGLE | 345×71 | Highlight menu aktif |
| `13:132` | boxicons:dashboard-alt-filled | FRAME | 46×46 | Ikon Dashboard (4 vector) |
| `13:138` | Vector | VECTOR | 46×35 | Ikon Kelola User |
| `15:179` | eos-icons:storage-class | FRAME | 41×41 | Ikon Mata Pelajaran |
| `15:181` | fluent:conference-room-24-filled | FRAME | 36×36 | Ikon Kelola kelas |
| `15:187` | ant-design:schedule-filled | FRAME | 36×36 | Ikon Kelola Jadwal |
| `15:189` | fluent-mdl2:c-r-m-report | FRAME | 29×29 | Ikon Laporan |
| `15:193` | basil:logout-solid | FRAME | 37×37 | Ikon Logout (2 vector) |
| `15:395` | Rectangle 128 | RECTANGLE | 1082×2 | Garis pemisah topbar |

### 5.2 Di Root Frame

| Node ID | Nama | Tipe | Ukuran | Keterangan |
|---|---|---|---|---|
| `15:404` | qlementine-icons:user-16 | **INSTANCE** | 49×48 | Avatar/ikon user topbar (2 vector `#0c6b53`) |
| `15:397` | akar-icons:bell | FRAME | 40×40 | Ikon notifikasi |
| `15:401` | weui:arrow-outlined | FRAME | 23×46 | Panah dropdown profil |
| `17:538` | weui:arrow-outlined | FRAME | 17×35 | Panah "Lihat Semua" |
| `24:85` | icon-park-solid:round | FRAME | 99×99 | Lingkaran + boxicons dashboard |
| `24:90` | icon-park-solid:round | FRAME | 99×99 | Duplikat persis `24:85` |
| `15:410` | icon-park-solid:round | FRAME | 99×99 | Lingkaran + fa7-solid:children (kartu 1) |
| `16:433` | icon-park-solid:round | FRAME | 99×99 | Lingkaran + fa-solid:chalkboard-teacher (kartu 2) |
| `16:442` | icon-park-solid:round | FRAME | 99×99 | Lingkaran + fa7-solid:children (kartu 3) |
| `16:451` | icon-park-solid:round | FRAME | 99×99 | Lingkaran + eos-icons:storage-class (kartu 4) |
| `16:462` | fluent:conference-room-24-filled | FRAME | 36×36 | Frame ikon tanpa child terdeteksi, posisi stray |
| `15:393`, `16:427`, `16:429`, `16:431`, `16:468` | Rectangle 127/129/130/131/132 | RECTANGLE | 243×151 (4 kartu), 1011×501 (panel) | Kartu utama |
| `24:73` | Rectangle 143 | RECTANGLE | 1011×77 | Highlight baris header tabel |
| `17:528`, `17:532`, `17:534`, `17:551` | Rectangle 104/139/140/142 | RECTANGLE | 221×58 | Background badge status |
| `16:473`, `16:477`, `16:479`, `16:481`, `17:483`, `17:541` | Rectangle 133/134/135/136/137/141 | RECTANGLE | 1011×2 / 1000×2 | Divider tabel |

## 6. Seluruh Teks yang Ditemukan

| Node ID | Teks | Font | Ukuran | Warna |
|---|---|---|---|---|
| `13:130` | TQA Darussalam | Poppins SemiBold | 25 | `#ffffff` |
| `13:148` | `Admin`<br>`wellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#ffffff` |
| `13:115` | Dashboard | Poppins SemiBold | 21 | `#ffffff` |
| `13:117` | Kelola User | Poppins SemiBold | 21 | `#ffffff` |
| `15:165` | Mata Pelajaran | Poppins SemiBold | 21 | `#ffffff` |
| `15:167` | Kelola kelas | Poppins SemiBold | 21 | `#ffffff` |
| `15:169` | Kelola Jadwal | Poppins SemiBold | 21 | `#ffffff` |
| `15:171` | Laporan | Poppins SemiBold | 21 | `#ffffff` |
| `15:175` | Logout | Poppins SemiBold | 21 | `#ffffff` |
| `17:536` | `Kamis, 15 Oktober  2026` (dua spasi sebelum 2026) | Poppins SemiBold | 24 | `#182433` |
| `15:408` | `Admin`<br>`wellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#182433` |
| `15:413` | `Dashboard Admin`<br>`Selamat datang, Admin...` | tidak dikembalikan | tidak dikembalikan | `#182433` |
| `15:415` | Total Santri | Poppins SemiBold | 18 | `#182433` |
| `15:417` | 92 | Poppins Bold | 32 | `#182433` |
| `16:438` | Total Guru | Poppins SemiBold | 18 | `#182433` |
| `16:440` | 6 | Poppins Bold | 32 | `#182433` |
| `16:447` | Total Kelas | Poppins SemiBold | 18 | `#182433` |
| `16:449` | `4\n` (diakhiri newline) | Poppins Bold | 32 | `#182433` |
| `16:456` | `Mata `⏎`pelajaran` | Poppins SemiBold | 18 | `#182433` |
| `16:458` | 3 | Poppins Bold | 32 | `#182433` |
| `16:475` | Jadwal Hari ini | Poppins Bold | 25 | `#182433` |
| `17:485` | Lihat Semua | Poppins SemiBold | 17 | `#182433` |
| `17:487` | Waktu | Poppins Bold | 19 | `#0c6b53` |
| `17:489` | Kelas | Poppins Bold | 19 | `#0c6b53` |
| `17:491` | Mata Pelajaran | Poppins Bold | 19 | `#0c6b53` |
| `17:493` | Guru | Poppins Bold | 19 | `#0c6b53` |
| `17:495` | Status | Poppins Bold | 19 | `#0c6b53` |
| `17:497` | 14.00 - 16.00 | Poppins SemiBold | 18 | `#182433` |
| `17:503` | MUBTADI’ | Poppins SemiBold | 18 | `#182433` |
| `17:510` | Tafsir | Poppins SemiBold | 18 | `#182433` |
| `993:142` | Ustzh. Anita | Poppins SemiBold | 18 | `#182433` |
| `17:522` | Berlangsung | Poppins SemiBold | 18 | `#096147` |
| `17:499` | 13.00 - 16.00 | Poppins SemiBold | 18 | `#182433` |
| `17:505` | MUTAWASSIT A | Poppins SemiBold | 18 | `#182433` |
| `17:512` | Tahsin | Poppins SemiBold | 18 | `#182433` |
| `993:148` | Ustzh. Anita | Poppins SemiBold | 18 | `#182433` |
| `17:526` | Berlangsung | Poppins SemiBold | 18 | `#096147` |
| `17:501` | 13.00 - 16.00 | Poppins SemiBold | 18 | `#182433` |
| `17:508` | MUTQIN | Poppins SemiBold | 18 | `#182433` |
| `17:514` | Tahfiz | Poppins SemiBold | 18 | `#182433` |
| `993:146` | Ustzh. Anita | Poppins SemiBold | 18 | `#182433` |
| `17:524` | Akan Datang | Poppins SemiBold | 18 | `#fbbc05` |
| `17:543` | 13.00 - 16.00 | Poppins SemiBold | 18 | `#182433` |
| `17:545` | MUTAWASSIT B | Poppins SemiBold | 18 | `#182433` |
| `17:547` | Tahfiz | Poppins SemiBold | 18 | `#182433` |
| `993:144` | Ustzh. Anita | Poppins SemiBold | 18 | `#182433` |
| `17:553` | Selesai | Poppins SemiBold | 18 | `#465362` |

## 7. Ukuran dan Posisi Elemen Penting

Koordinat relatif terhadap root frame `Desktop - 2` (sesuai respons FigCraft).

### 7.1 Sidebar & Topbar

| Node ID | Elemen | Posisi (x, y) | Ukuran (w × h) |
|---|---|---|---|
| `13:111` | Background sidebar | (-22, -20) | 380 × 1110 |
| `13:125` | Ikon hamburger | (20, 26) | 54 × 54 |
| `13:113` | Ikon bulat logo | (141, 106) | 69 × 69 |
| `13:128` | Logo gambar | (127, 100) | 98 × 63 |
| `13:130` | TQA Darussalam | (58, 173) | 246 × 52 |
| `13:144` | Ikon user sidebar | (20, 247) | 61 × 55 |
| `13:148` | Admin + email sidebar | (100, 241) | 218 × 79 |
| `13:153` | Highlight menu Dashboard | (-9, 330) | 345 × 71 |
| `13:132` | Ikon Dashboard | (34, 339) | 46 × 46 |
| `13:115` | Teks Dashboard | (110, 349) | 246 × 52 |
| `13:138` | Ikon Kelola User | (37, 417) | 46 × 35 |
| `13:117` | Teks Kelola User | (110, 422) | 132 × 36 |
| `15:179` | Ikon Mata Pelajaran | (39, 483) | 41 × 41 |
| `15:165` | Teks Mata Pelajaran | (112, 491) | 172 × 33 |
| `15:181` | Ikon Kelola kelas | (42, 558) | 36 × 36 |
| `15:167` | Teks Kelola kelas | (108, 562) | 134 × 39 |
| `15:187` | Ikon Kelola Jadwal | (43, 635) | 36 × 36 |
| `15:169` | Teks Kelola Jadwal | (108, 638) | 160 × 31 |
| `15:189` | Ikon Laporan | (51, 706) | 29 × 29 |
| `15:171` | Teks Laporan | (108, 704) | 99 × 41 |
| `15:193` | Ikon Logout | (43, 771) | 37 × 37 |
| `15:175` | Teks Logout | (110, 773) | 97 × 35 |
| `15:395` | Garis pemisah topbar | (358, 115) | 1082 × 2 |
| `17:536` | Tanggal | (393, 47) | 297 × 38 |
| `15:397` | Ikon lonceng | (1010, 38) | 40 × 40 |
| `15:404` | Avatar topbar | (1084, 33) | 49 × 48 |
| `15:408` | Teks admin topbar | (1152, 26) | 218 × 79 |
| `15:401` | Panah profil | (1425, 48) | 23 × 46 |

### 7.2 Header Konten & Kartu Statistik

| Node ID | Elemen | Posisi (x, y) | Ukuran (w × h) |
|---|---|---|---|
| `24:85`, `24:90` | Ikon bulat dashboard (duplikat) | (388, 125) | 99 × 99 |
| `15:413` | Judul sambutan | (497, 135) | 487 × 64 |
| `15:393` | Kartu Total Santri | (398, 247) | 243 × 151 |
| `15:410` | Ikon kartu 1 | (405, 273) | 99 × 99 |
| `15:415` | Label Total Santri | (504, 278) | 246 × 52 |
| `15:417` | Angka 92 | (537, 311) | 69 × 46 |
| `16:427` | Kartu Total Guru | (654, 247) | 243 × 151 |
| `16:433` | Ikon kartu 2 | (664, 273) | 99 × 99 |
| `16:438` | Label Total Guru | (776, 278) | 246 × 52 |
| `16:440` | Angka 6 | (802, 310) | 69 × 46 |
| `16:429` | Kartu Total Kelas | (910, 247) | 243 × 151 |
| `16:442` | Ikon kartu 3 | (928, 273) | 99 × 99 |
| `16:447` | Label Total Kelas | (1033, 276) | 246 × 52 |
| `16:449` | Angka 4 | (1064, 311) | 69 × 46 |
| `16:431` | Kartu Mata pelajaran | (1166, 247) | 243 × 151 |
| `16:451` | Ikon kartu 4 | (1184, 276) | 99 × 99 |
| `16:456` | Label Mata pelajaran | (1211, 259) | 246 × 52 |
| `16:458` | Angka 3 | (1320, 316) | 69 × 46 |
| `16:462` | Frame ikon stray | (936, 417) | 36 × 36 |

### 7.3 Panel Jadwal

| Node ID | Elemen | Posisi (x, y) | Ukuran (w × h) |
|---|---|---|---|
| `16:468` | Kartu panel jadwal | (389, 458) | 1011 × 501 |
| `16:475` | Judul "Jadwal Hari ini" | (418, 485) | 246 × 52 |
| `17:485` | Teks "Lihat Semua" | (1211, 489) | 173 × 33 |
| `17:538` | Panah "Lihat Semua" | (1369, 491) | 17 × 35 |
| `16:473` | Divider atas tabel | (389, 537) | 1011 × 2 |
| `24:73` | Background baris header | (389, 539) | 1011 × 77 |
| `17:487` | Waktu | (426, 561) | 120 × 52 |
| `17:489` | Kelas | (627, 561) | 120 × 52 |
| `17:491` | Mata Pelajaran | (783, 561) | 152 × 52 |
| `17:493` | Guru | (1011, 562) | 152 × 52 |
| `17:495` | Status | (1234, 562) | 152 × 52 |
| `16:477` | Divider bawah header | (389, 616) | 1011 × 2 |
| `17:497` | Waktu baris 1 | (418, 643) | 246 × 52 |
| `17:503` | Kelas baris 1 | (597, 641) | 246 × 52 |
| `17:510` | Mapel baris 1 | (809, 645) | 246 × 52 |
| `993:142` | Guru baris 1 | (988, 639) | 246 × 52 |
| `17:528` | Badge baris 1 | (1163, 626) | 221 × 58 |
| `17:522` | Status baris 1 | (1221, 639) | 246 × 52 |
| `16:479` | Divider baris 1–2 | (394, 695) | 1000 × 2 |
| `17:499` | Waktu baris 2 | (418, 725) | 246 × 52 |
| `17:505` | Kelas baris 2 | (597, 722) | 246 × 52 |
| `17:512` | Mapel baris 2 | (809, 722) | 246 × 52 |
| `993:148` | Guru baris 2 | (988, 719) | 246 × 52 |
| `17:532` | Badge baris 2 | (1165, 707) | 221 × 58 |
| `17:526` | Status baris 2 | (1224, 724) | 246 × 52 |
| `16:481` | Divider baris 2–3 | (397, 774) | 1000 × 2 |
| `17:501` | Waktu baris 3 | (418, 801) | 246 × 52 |
| `17:508` | Kelas baris 3 | (597, 802) | 246 × 52 |
| `17:514` | Mapel baris 3 | (812, 802) | 246 × 52 |
| `993:146` | Guru baris 3 | (991, 797) | 246 × 52 |
| `17:534` | Badge baris 3 | (1165, 786) | 221 × 58 |
| `17:524` | Status baris 3 | (1221, 801) | 246 × 52 |
| `17:483` | Divider baris 3–4 | (397, 853) | 1000 × 2 |
| `17:543` | Waktu baris 4 | (418, 883) | 246 × 52 |
| `17:545` | Kelas baris 4 | (597, 881) | 246 × 52 |
| `17:547` | Mapel baris 4 | (812, 881) | 246 × 52 |
| `993:144` | Guru baris 4 | (991, 875) | 246 × 52 |
| `17:551` | Badge baris 4 | (1165, 864) | 221 × 58 |
| `17:553` | Status baris 4 | (1245, 880) | 246 × 52 |
| `17:541` | Divider bawah baris 4 | (397, 931) | 1000 × 2 |

## 8. Catatan Hubungan Antarkomponen

- **Sidebar** dibungkus `Group 36 → Group 35`, sementara topbar berada langsung di root. Garis horizontal topbar (`15:395`) secara layer ikut berada di dalam grup sidebar meskipun secara visual membentang ke area konten (x 358–1440).
- **Data akun admin yang sama** (`Admin` + `wellyzahra@gmail.com`) muncul dua kali sebagai node teks terpisah: sidebar (`13:148`, putih) dan topbar (`15:408`, `#182433`).
- **Kartu statistik bersifat manual**: setiap kartu adalah RECTANGLE terpisah dan ikon/teks menjadi sibling langsung di root frame, tanpa komponen kartu yang dapat dipakai ulang.
- **Tabel jadwal juga manual layer-per-layer**:
  - Header tabel berada di atas `Rectangle 143` (`24:73`, highlight `#f1f7f5`).
  - Setiap baris data memiliki 5 teks lepas + 1 badge background + 1 teks status.
  - Garis pemisah adalah 6 node rectangle terpisah, bukan border tabel.
- **Badge status**: setiap status memakai pasangan background rectangle (`17:528`, `17:532`, `17:534`, `17:551`) dan teks di atasnya; warna pasangan berbeda sesuai jenis status.
- **Ikon kartu statistik** memakai pola sama: `icon-park-solid:round` (lingkaran `#e5f4f1`) berisi frame ikon tambahan dengan glyph `#0c6b53`.
- **Header konten** memakai dua ikon bulat (`24:85` dan `24:90`) yang identik dan berada di koordinat yang sama.
- **Logo sidebar** memakai dua elemen di area yang sama: `13:113` (lingkaran ikon 69×69) dan `13:128` (gambar logo 98×63) yang saling tumpang tindih secara posisi.
- **Topbar** tidak memiliki layer background khusus; hanya teks/ikon di atas fill root `#f9fafc` dan garis pemisah y=115.

## 9. Temuan Masalah / Ketidakkonsistenan Desain

1. **Duplikat ikon header**: `24:85` dan `24:90` identik (sama-sama `icon-park-solid:round` berisi `boxicons:dashboard-alt-filled`), posisi sama (388, 125), ukuran sama 99×99, keduanya `visible: true`. Berpotensi layer ganda tak terpakai.
2. **Tumpang tindih logo sidebar**: `13:113` (69×69) dan `13:128` (98×63) menempati area yang sama di sekitar (127–141, 100–175). Perlu dipastikan apakah salah satunya harus dihapus/dipindah.
3. **Frame ikon tanpa isi/stray**: `16:462` (`fluent:conference-room-24-filled`) berukuran 36×36 pada (936, 417), berada di luar kartu statistik (kartu berakhir y=398) dan tidak memiliki child terdeteksi.
4. **Badge "Akan Datang" berpotensi rendah kontras**: teks `#fbbc05` di atas `#fef3c7`. Perhitungan indikatif rasio kontras ±1.5:1, jauh di bawah WCAG AA 4.5:1 untuk teks normal. Perlu verifikasi visual.
5. **Alignment kartu tidak seragam**:
   - Baris kartu berada di x 398–1409, sedangkan panel jadwal di x 389–1400 (selisih 9 px kiri/kanan).
   - Offset ikon di kartu 1 & 2 (7 px dan 10 px dari tepi kartu) berbeda dengan kartu 3 & 4 (18 px).
   - Posisi angka di kartu 1–4: x 537, 802, 1064, 1320 (selisih dari tepi kartu 139, 148, 154, 154).
6. **Lebar text box melebihi kontainer**:
   - Label kartu berlebar 246 px di dalam kartu selebar 243 px (mis. `15:415` dari x=504 sampai 750, melewati tepi kanan kartu 641).
   - Label `16:456` di x=1211–1457 melewati lebar frame 1440 (terpotong secara root `clipsContent: true`), sementara teksnya dipecah manual menjadi `Mata ` + newline + `pelajaran`, berbeda dari label kartu lain yang satu baris.
   - Teks isi tabel berlebar 246 px saling tumpang tindih secara bounding box antar kolom (mis. Waktu x 418–664 vs Kelas x 597; Mapel x 809–1055 vs Guru x 988; Guru x 988–1234 vs Status x 1221).
7. **Ketidakkonsistenan divider tabel**:
   - `16:473` dan `16:477` lebar 1011, x=389, radius 0.
   - `16:479`, `16:481`, `17:483`, `17:541` lebar 1000, x=394/397, radius 5.
   - Terjadi pergeseran posisi dan perubahan lebar/radius antar baris.
8. **Posisi badge dan teks status tidak konsisten**: badge baris 1 di x=1163, baris lain x=1165; teks status x=1221, 1224, 1221, 1245. Teks "Selesai" bergeser 24 px dibanding baris 1–3.
9. **Penulisan teks tidak konsisten (perlu konfirmasi, belum tentu kesalahan final)**:
   - "Kelola User" vs "Kelola kelas" (huruf k kecil) vs "Kelola Jadwal"; "Mata Pelajaran" (header) vs "Mata pelajaran" (label kartu).
   - "MUBTADI’" memakai apostrof tipografis; "Ustzh. Anita" memakai titik.
   - Tanggal `Kamis, 15 Oktober  2026` memiliki dua spasi sebelum tahun; angka `4\n` memiliki newline di akhir.
   - Jam memakai format titik (`14.00 - 16.00`, `13.00 - 16.00`) dan baris 1 berbeda durasi (14.00–16.00) dari tiga baris lain (13.00–16.00) — perlu dikonfirmasi apakah data contoh atau kesalahan salin.
   - Judul `Dashboard Admin / Selamat datang, Admin...` memakai elipsis, kemungkinan teks placeholder atau terpotong; perlu dikonfirmasi copy final.
10. **Ukuran/alignment ikon sidebar tidak seragam**: ukuran bervariasi 46×46, 46×35, 41×41, 36×36, 29×29, 37×37 dengan x 34–51; jarak vertikal menu 69–76 px tidak konsisten (y 349 → 422 → 491 → 562 → 638 → 704 → 773).
11. **Highlight baris header tabel** `24:73` menutupi y 539–616, tepat di antara divider `16:473` (y 537) dan `16:477` (y 616), sementara teks header tabel berada di dalam highlight; perlu dipastikan apakah highlight ini memang untuk header (bukan baris data pertama).
12. **Posisi vertikal elemen topbar berbeda-beda**: tanggal y=47, lonceng y=38, avatar y=33, teks admin y=26, panah y=48 — baseline/posisi vertikal tidak seragam karena manual placement.

## 10. Informasi yang Belum Dapat Diverifikasi

- **Font size/family `13:148`, `15:408`, `15:413`** tidak dikembalikan lengkap oleh tool (field `fontSize` kosong; `15:413` `fontName` juga kosong). Tidak disimpulkan.
- **Isi gambar** pada `image 6` (`13:128`) tidak dapat dibaca dari metadata (hanya tipe fill IMAGE), sehingga bentuk/logo aktual belum diverifikasi.
- **Tampilan visual aktual** (hasil render) belum diverifikasi; analisis di atas berdasar data node Figma. Hal seperti kontras badge, tumpang tindih ikon/logo, dan pemotongan label `16:456` perlu dicek secara visual/export.
- **Interaksi** (navigasi menu, tombol logout, lonceng, dropdown panah) tidak terlihat sebagai komponen interaktif/prototype pada data layer yang diperiksa — tidak dapat dipastikan dari audit struktur ini.
- **Data isi tabel dan angka statistik** hanya dapat dibaca sebagai teks statis; tidak ada informasi sumber data di layer.
- **Anotasi/komentar Figma, prototyping, dan variable binding** belum diperiksa pada sesi ini.

## 11. Batasan Audit

- Audit dilakukan **read-only** melalui FigCraft channel `design-1`; tidak ada elemen Figma yang dibuat, diubah, atau dihapus.
- Pembacaan dilakukan per kelompok layer (`nodes method get` / `get_batch`) dan tidak mengambil kesimpulan di luar data node yang terbaca.
- Temuan yang bersifat dugaan (mis. kontras, duplikasi, alignment) ditandai sebagai hal yang perlu verifikasi visual/konfirmasi desain.
