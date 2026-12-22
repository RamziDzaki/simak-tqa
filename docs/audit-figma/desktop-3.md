# Audit Desain Figma — Kelola User (`Desktop - 3`)

> Dokumentasi hasil audit read-only menggunakan FigCraft (channel `design-1`).
> File Figma: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 3** (`15:278`) · Tanggal audit: 2026-12-20.
> Tidak ada perubahan yang dilakukan pada desain Figma maupun file proyek.
> Pembacaan dilakukan per kelompok layer dengan `nodes(method: "get")` dan `nodes(method: "get_batch")`.

## 1. Identitas Frame

| Atribut | Nilai |
|---|---|
| Nama | `Desktop - 3` |
| Node ID | `15:278` |
| Tipe | `FRAME` |
| Posisi di page | x = 3465, y = 188 |
| Ukuran | 1440 × 1024 px |
| Fill | `#f9fafc` |
| Corner radius | 0 |
| Clips content | `true` |
| Jumlah child langsung | **58 node** |
| Grup utama | `Group 12` (`139:884`, GROUP, 966×525, **94 child**) |
| Total node teks | 53 (25 di root frame + 28 di dalam `Group 12`) |

## 2. Fungsi Halaman

Berdasarkan elemen yang ditemukan, frame ini adalah halaman **Kelola User — data Santri** pada dashboard admin TQA Darussalam:

- Judul halaman: **"Kelola User / Kelola data santri, guru dan Admin..."**
- Tab aktif: **Santri** (hijau), dengan tab **Guru**, **Admin**, dan tombol **+ Tambah Santri**.
- Toolbar pencarian dan filter: **Cari Santri...**, **Semua Kelas**, **Semua Status**.
- Tabel data santri dengan kolom **NO, Nama Santri, Kelas, Status, QR Barcode, Aksi**.
- Enam baris data contoh (semuanya bernama "Welly Zahra"), status mayoritas **Aktif**, satu baris **Nonaktif**.
- Pagination di bawah tabel.
- Sidebar kiri dengan menu aktif **Kelola User** (highlight `#2dd4c0`).

## 3. Struktur Layout dan Hierarki Parent-Child

### 3.1 Fakta Struktur Layer (Figma)

- Root `Desktop - 3` (`15:278`) memiliki **58 child langsung**.
- Berbeda dari Desktop - 2, **sidebar pada frame ini tidak dibungkus group**; background, ikon, dan teks sidebar menjadi child langsung root frame.
- Terdapat satu grup besar: **`Group 12` (`139:884`, GROUP, x=416, y=437, 966×525)** dengan **94 child**, yang menampung panel tabel, header tabel, divider, nomor, kelas, status, QR, aksi, dan pagination.
- **Enam teks nama santri** (`993:234`, `993:236`, `993:244`, `993:238`, `993:240`, `993:242`) justru berada **langsung di root frame**, bukan di dalam `Group 12`, meskipun secara visual berada di dalam tabel.
- Tidak ada auto-layout; seluruh layout disusun manual.

### 3.2 Pengelompokan Konseptual (hasil analisis, bukan struktur layer)

1. **Sidebar** x -22 s/d 358.
2. **Topbar** area x 358–1440, dipisahkan garis `24:67` di y=115.
3. **Header konten** x 388–988: ikon bulat + judul "Kelola User".
4. **Baris tab** y 265–322: Santri / Guru / Admin / + Tambah Santri.
5. **Baris filter** y 360–411: pencarian + 2 dropdown.
6. **Panel tabel** x 416, y 437, 963×525, diakhiri pagination.

### 3.3 Pohon Hirarki

```text
Desktop - 3 (15:278, FRAME 1440×1024, 58 child)
├─ [Sidebar — child langsung root]
│  ├─ Rectangle 104 (15:279) — bg sidebar 380×1110 #0c6b53
│  ├─ lucide:text-align-justify (15:285) — ikon hamburger
│  ├─ icon-park-solid:round (15:281) — ikon bulat logo
│  ├─ image 6 (15:287) — logo gambar
│  ├─ TQA Darussalam (15:283)
│  ├─ qlementine-icons:user-16 (15:280, INSTANCE)
│  ├─ Admin\nwellyzahra@gmail.com (15:284)
│  ├─ Rectangle 105 (21:555) — highlight menu aktif
│  ├─ boxicons:dashboard-alt-filled (15:290) + Dashboard (15:289)
│  ├─ Vector (15:295) + Kelola User (15:296)
│  ├─ eos-icons:storage-class (15:302) + Mata Pelajaran (15:297)
│  ├─ fluent:conference-room-24-filled (15:304) + Kelola kelas (15:298)
│  ├─ ant-design:schedule-filled (15:306) + Kelola Jadwal (15:299)
│  ├─ fluent-mdl2:c-r-m-report (15:308) + Laporan (15:300)
│  ├─ basil:logout-solid (15:310) + Logout (15:301)
│  └─ fa-solid:chalkboard-teacher (24:135) — frame tanpa child, area hamburger
├─ [Topbar]
│  ├─ Kamis, 15 Oktober 2026 (24:51)
│  ├─ akar-icons:bell (24:53)
│  ├─ qlementine-icons:user-16 (24:63, INSTANCE)
│  ├─ Admin\nwellyzahra@gmail.com (24:58)
│  ├─ weui:arrow-outlined (24:60)
│  └─ Rectangle 128 (24:67) — garis pemisah topbar
├─ [Header konten]
│  ├─ icon-park-solid:round (24:106) — lingkaran #e5f4f1 + glyph #0c6b53
│  └─ Kelola User\nKelola data santri, guru dan Admin... (24:69)
├─ [Tabs]
│  ├─ Rectangle 143 (24:116) — tab Santri aktif
│  ├─ Rectangle 145 (24:130) — tab Guru
│  ├─ Rectangle 144 (24:128) — tab Admin
│  ├─ Rectangle 155 (24:211) — tombol + Tambah Santri
│  ├─ fa7-solid:children (24:132) + Santri (24:118)
│  ├─ Vector (24:136) + Guru (24:124)
│  ├─ clarity:administrator-solid (24:142) + Admin (24:126)
│  └─ + Tambah Santri (24:213)
├─ [Filter]
│  ├─ Rectangle 102 (24:75) + basil:search-outline (24:155) + Cari Santri... (24:77)
│  ├─ Rectangle 146 (24:159) + Semua Kelas (24:163) + weui:arrow-outlined (24:167)
│  └─ Rectangle 147 (24:161) + Semua Status (24:165) + weui:arrow-outlined (24:170)
├─ [Nama santri — root, di luar Group 12]
│  ├─ Welly Zahra (993:234), (993:242), (993:240), (993:238), (993:236), (993:244)
└─ Group 12 (139:884) — 94 child
   ├─ Rectangle 132 (24:71) — panel tabel 963×525
   ├─ Rectangle 148 (24:173) + Rectangle 149 (24:189) — header bg
   ├─ Header: NO (24:175), Nama Santri (24:177), Kelas (24:179), Status (24:181), QR Barcode (24:183), Aksi (24:185)
   ├─ Divider: 24:187, 24:191, 24:193, 24:195, 24:197, 24:199
   ├─ Baris 1–6: nomor, kelas, badge status, teks status, QR image, eye icon, print icon, tombol edit/delete
   └─ Pagination: 52:606, 52:608, 52:610, 52:612, 52:614, 52:628 + teks 52:618, 52:616, 52:620, 52:630 + arrow 52:622, 52:625
```

## 4. Identitas Visual dan Tipografi

### 4.1 Tipografi

Semua teks yang mengembalikan data font memakai **Poppins**, line height `AUTO`.

| Penggunaan | Node | Style | Ukuran |
|---|---|---|---|
| Nama sistem sidebar | `15:283` | Poppins SemiBold | 25 |
| Menu sidebar | `15:289`, `15:296`, `15:297`, `15:298`, `15:299`, `15:300`, `15:301` | Poppins SemiBold | 21 |
| Admin sidebar | `15:284` | Poppins SemiBold | tidak dikembalikan |
| Tanggal topbar | `24:51` | Poppins SemiBold | 24 |
| Admin topbar | `24:58` | Poppins SemiBold | tidak dikembalikan |
| Judul halaman | `24:69` | tidak dikembalikan | tidak dikembalikan |
| Placeholder filter | `24:77`, `24:163`, `24:165` | Poppins Medium | 16 |
| Label tab | `24:118`, `24:124`, `24:126`, `24:213` | Poppins SemiBold | 19 |
| Header tabel | `24:175`, `24:177`, `24:179`, `24:181`, `24:183`, `24:185` | Poppins Bold | 19 |
| Nomor, nama, kelas | `24:201`, `25:432`, `52:590`, `52:592`, `52:594`, `52:596`, `993:234`, `993:236`, `993:238`, `993:240`, `993:242`, `993:244`, `24:205`, `25:436`, `52:582`, `52:584`, `52:586`, `52:588` | Poppins SemiBold | 16 |
| Status | `24:207`, `52:574`, `52:576`, `52:578`, `52:580`, `25:440` | Poppins SemiBold | 18 |
| Pagination | `52:618`, `52:616`, `52:620`, `52:630` | Poppins Medium | 18 |

### 4.2 Palet Warna

| Peran | Warna |
|---|---|
| Background frame | `#f9fafc` |
| Sidebar | `#0c6b53` |
| Highlight menu aktif | `#2dd4c0` |
| Teks sidebar/tab aktif | `#ffffff` |
| Teks utama | `#182433` |
| Teks sekunder/tab nonaktif | `#465362` |
| Placeholder filter | `#647182` |
| Border input/filter/tab | `#dce2e7` |
| Divider tabel | `#e9edf0` |
| Header tabel | `#f1f7f5` |
| Teks header tabel | `#0c6b53` |
| Status Aktif | bg `#e6f8ec`, teks `#096147` |
| Status Nonaktif | bg `#fee2e2`, teks `#a51f23` |
| Tombol edit | bg `#fef3c7`, ikon `#fbbc05` |
| Tombol hapus | bg `#fee2e2`, ikon `#a51f23` |
| Ikon QR (eye) & print | `#000000` |
| Border pagination | `#000000` |
| Ikon sidebar | `#ffffff` |
| Ikon topbar | `#465362`; avatar `#0c6b53` |

### 4.3 Radius, Border, Efek

- Tab: radius **7 px**, tinggi 57 px; tab aktif & tombol tambah fill `#0c6b53`, tab nonaktif putih dengan stroke `#dce2e7` 1 px.
- Filter: radius **10 px**, stroke `#dce2e7` 1 px.
- Panel tabel: radius **10 px**, fill putih, **DROP_SHADOW** radius 4, warna `#61b55c80`, opacity 0.5, offset (0, 4).
- Header tabel: radius 10 px pada `24:173`; ditambah `24:189` radius 0 untuk meratakan bagian bawah.
- Badge status: radius **7 px**.
- Tombol aksi: radius **5 px** (dengan stroke sewarna fill).
- Kotak pagination: radius **2 px**, stroke hitam 1 px.
- Divider: tinggi 2 px, radius 5.
- Tidak ada stroke pada panel tabel (hanya fill).

## 5. Inventaris Komponen

### 5.1 Sidebar dan Topbar

| Node ID | Nama | Tipe | Ukuran | Warna/Keterangan |
|---|---|---|---|---|
| `15:279` | Rectangle 104 | RECTANGLE | 380×1110 | bg `#0c6b53`, radius 5 |
| `15:285` | lucide:text-align-justify | FRAME | 54×54 | Stroke ikon `#ffffff` |
| `15:281` | icon-park-solid:round | FRAME | 69×69 | Vektor putih |
| `15:287` | image 6 | RECTANGLE | 98×63 | Fill IMAGE |
| `15:280` | qlementine-icons:user-16 | INSTANCE | 61×55 | 2 vektor putih |
| `21:555` | Rectangle 105 | RECTANGLE | 345×71 | Highlight `#2dd4c0`, radius 5 |
| `15:290` | boxicons:dashboard-alt-filled | FRAME | 46×46 | 4 vektor putih |
| `15:295` | Vector | VECTOR | 46×35 | Ikon Kelola User, putih |
| `15:302` | eos-icons:storage-class | FRAME | 41×41 | Vektor putih |
| `15:304` | fluent:conference-room-24-filled | FRAME | 36×36 | Vektor putih |
| `15:306` | ant-design:schedule-filled | FRAME | 36×36 | Vektor putih |
| `15:308` | fluent-mdl2:c-r-m-report | FRAME | 29×29 | Vektor putih |
| `15:310` | basil:logout-solid | FRAME | 37×37 | 2 vektor putih |
| `24:135` | fa-solid:chalkboard-teacher | FRAME | 47×38 | **Tanpa child**, posisi (26, 31) |
| `24:53` | akar-icons:bell | FRAME | 40×40 | Stroke `#465362` |
| `24:60` | weui:arrow-outlined | FRAME | 23×46 | Vektor `#465362` |
| `24:63` | qlementine-icons:user-16 | INSTANCE | 49×48 | 2 vektor `#0c6b53` |
| `24:67` | Rectangle 128 | RECTANGLE | 1082×2 | `#dce2e7` |

### 5.2 Header, Tab, dan Filter

| Node ID | Nama | Tipe | Ukuran | Warna/Keterangan |
|---|---|---|---|---|
| `24:106` | icon-park-solid:round | FRAME | 99×99 | Lingkaran `#e5f4f1` + glyph `#0c6b53` |
| `24:116` | Rectangle 143 | RECTANGLE | 228×57 | Tab Santri, `#0c6b53`, radius 7 |
| `24:130` | Rectangle 145 | RECTANGLE | 228×57 | Tab Guru, putih, stroke `#dce2e7` |
| `24:128` | Rectangle 144 | RECTANGLE | 228×57 | Tab Admin, putih, stroke `#dce2e7` |
| `24:211` | Rectangle 155 | RECTANGLE | 228×57 | Tombol + Tambah, `#0c6b53` |
| `24:132` | fa7-solid:children | FRAME | 33×33 | Vektor putih (Santri) |
| `24:136` | Vector | VECTOR | 32×27 | `#465362` (Guru) |
| `24:142` | clarity:administrator-solid | FRAME | 33×33 | Vektor `#465362` (Admin) |
| `24:75` | Rectangle 102 | RECTANGLE | 471×51 | Search box, radius 10 |
| `24:159` | Rectangle 146 | RECTANGLE | 226×51 | Dropdown kelas, radius 10 |
| `24:161` | Rectangle 147 | RECTANGLE | 226×51 | Dropdown status, radius 10 |
| `24:155` | basil:search-outline | FRAME | 41×41 | Vektor `#465362` |
| `24:167` | weui:arrow-outlined | FRAME | 23×46 | `#465362` |
| `24:170` | weui:arrow-outlined | FRAME | 23×46 | `#465362` |

### 5.3 Panel Tabel (`Group 12`)

| Node ID | Nama | Tipe | Ukuran | Keterangan |
|---|---|---|---|---|
| `139:884` | Group 12 | GROUP | 966×525 | Grup isi tabel, 94 child |
| `24:71` | Rectangle 132 | RECTANGLE | 963×525 | Panel putih radius 10 + shadow |
| `24:173` | Rectangle 148 | RECTANGLE | 963×77 | Header bg `#f1f7f5`, radius 10 |
| `24:189` | Rectangle 149 | RECTANGLE | 963×21 | Penutup bawah header `#f1f7f5` |
| `24:187`, `24:191`, `24:193`, `24:195`, `24:197`, `24:199` | Rectangle 135/150/151/152/153/154 | RECTANGLE | 953×2 | Divider `#e9edf0`, radius 5 |
| `52:606`, `52:608`, `52:610`, `52:612`, `52:614`, `52:628` | Rectangle 106/174/175/176/177/178 | RECTANGLE | 35×33 | Kotak pagination, stroke `#000000`, radius 2 |
| `52:622`, `52:625` | weui:arrow-outlined | FRAME | 18×36 | Panah pagination `#465362` |
| `25:225`, `25:448`, `51:528`, `51:531`, `51:534`, `51:537` | fluent:print-24-filled | FRAME | 44×44 | Ikon print `#000000` |
| `25:233`, `25:442`, `51:544`, `51:540`, `51:556`, `51:560` | basil:eye-solid | FRAME | 40×40 | 2 vektor `#000000` |
| `25:236`, `25:453`, `51:489`, `51:492`, `51:476`, `51:465` | fe:edit | FRAME | 34×34 | Ikon edit `#fbbc05` |
| `25:244`, `25:458`, `51:525`, `51:516`, `51:507`, `51:421` | fluent:delete-32-filled | FRAME | 33×33 | Ikon hapus `#a51f23` |

## 6. Seluruh Teks

### 6.1 Sidebar, Topbar, Header, Tab, Filter

| Node ID | Teks | Font | Ukuran | Warna |
|---|---|---|---|---|
| `15:283` | TQA Darussalam | Poppins SemiBold | 25 | `#ffffff` |
| `15:284` | `Admin`<br>`wellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#ffffff` |
| `15:289` | Dashboard | Poppins SemiBold | 21 | `#ffffff` |
| `15:296` | Kelola User | Poppins SemiBold | 21 | `#ffffff` |
| `15:297` | Mata Pelajaran | Poppins SemiBold | 21 | `#ffffff` |
| `15:298` | Kelola kelas | Poppins SemiBold | 21 | `#ffffff` |
| `15:299` | Kelola Jadwal | Poppins SemiBold | 21 | `#ffffff` |
| `15:300` | Laporan | Poppins SemiBold | 21 | `#ffffff` |
| `15:301` | Logout | Poppins SemiBold | 21 | `#ffffff` |
| `24:51` | `Kamis, 15 Oktober  2026` (dua spasi) | Poppins SemiBold | 24 | `#182433` |
| `24:58` | `Admin`<br>`wellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#182433` |
| `24:69` | `Kelola User`<br>`Kelola data santri, guru dan Admin...` | tidak dikembalikan | tidak dikembalikan | `#182433` |
| `24:118` | Santri | Poppins SemiBold | 19 | `#ffffff` |
| `24:124` | Guru | Poppins SemiBold | 19 | `#465362` |
| `24:126` | Admin | Poppins SemiBold | 19 | `#465362` |
| `24:213` | + Tambah Santri | Poppins SemiBold | 19 | `#ffffff` |
| `24:77` | Cari Santri... | Poppins Medium | 16 | `#647182` |
| `24:163` | Semua Kelas | Poppins Medium | 16 | `#647182` |
| `24:165` | Semua Status | Poppins Medium | 16 | `#647182` |

### 6.2 Header dan Isi Tabel

| Node ID | Teks | Font | Ukuran | Warna |
|---|---|---|---|---|
| `24:175` | NO | Poppins Bold | 19 | `#0c6b53` |
| `24:177` | Nama Santri | Poppins Bold | 19 | `#0c6b53` |
| `24:179` | Kelas | Poppins Bold | 19 | `#0c6b53` |
| `24:181` | Status | Poppins Bold | 19 | `#0c6b53` |
| `24:183` | QR Barcode | Poppins Bold | 19 | `#0c6b53` |
| `24:185` | Aksi | Poppins Bold | 19 | `#0c6b53` |
| `24:201` | 1 | Poppins SemiBold | 16 | `#182433` |
| `25:432` | 2 | Poppins SemiBold | 16 | `#182433` |
| `52:590` | 3 | Poppins SemiBold | 16 | `#182433` |
| `52:592` | 4 | Poppins SemiBold | 16 | `#182433` |
| `52:594` | 5 | Poppins SemiBold | 16 | `#182433` |
| `52:596` | 6 | Poppins SemiBold | 16 | `#182433` |
| `993:234` | Welly Zahra | Poppins SemiBold | 16 | `#182433` |
| `993:242` | Welly Zahra | Poppins SemiBold | 16 | `#182433` |
| `993:240` | Welly Zahra | Poppins SemiBold | 16 | `#182433` |
| `993:238` | Welly Zahra | Poppins SemiBold | 16 | `#182433` |
| `993:236` | Welly Zahra | Poppins SemiBold | 16 | `#182433` |
| `993:244` | Welly Zahra | Poppins SemiBold | 16 | `#182433` |
| `24:205` | MUTAWASSIT A | Poppins SemiBold | 16 | `#182433` |
| `25:436` | MUTAWASSIT B | Poppins SemiBold | 16 | `#182433` |
| `52:582` | MUTAWASSIT A | Poppins SemiBold | 16 | `#182433` |
| `52:584` | MUTAWASSIT A | Poppins SemiBold | 16 | `#182433` |
| `52:586` | MUTAWASSIT A | Poppins SemiBold | 16 | `#182433` |
| `52:588` | MUTAWASSIT A | Poppins SemiBold | 16 | `#182433` |
| `24:207` | Aktif | Poppins SemiBold | 18 | `#096147` |
| `52:574` | Aktif | Poppins SemiBold | 18 | `#096147` |
| `52:576` | Aktif | Poppins SemiBold | 18 | `#096147` |
| `52:578` | Aktif | Poppins SemiBold | 18 | `#096147` |
| `52:580` | Aktif | Poppins SemiBold | 18 | `#096147` |
| `25:440` | Nonaktif | Poppins SemiBold | 18 | `#a51f23` |
| `52:618` | 1 | Poppins Medium | 18 | `#182433` |
| `52:616` | 2 | Poppins Medium | 18 | `#182433` |
| `52:620` | ... | Poppins Medium | 18 | `#182433` |
| `52:630` | 7 | Poppins Medium | 18 | `#182433` |

## 7. Ukuran dan Posisi Elemen Penting

Koordinat relatif root frame `Desktop - 3`.

### 7.1 Sidebar dan Topbar

| Node | Elemen | Posisi | Ukuran |
|---|---|---|---|
| `15:279` | Background sidebar | (-22, -20) | 380×1110 |
| `15:285` | Hamburger | (20, 26) | 54×54 |
| `15:281` | Ikon bulat logo | (148, 107) | 69×69 |
| `15:287` | Logo gambar | (133, 101) | 98×63 |
| `15:283` | TQA Darussalam | (78, 179) | 246×52 |
| `15:280` | Ikon user sidebar | (27, 247) | 61×55 |
| `15:284` | Admin sidebar | (108, 242) | 218×79 |
| `15:290` | Ikon Dashboard | (34, 339) | 46×46 |
| `15:289` | Teks Dashboard | (108, 346) | 246×52 |
| `21:555` | Highlight menu aktif | (-9, 401) | 345×71 |
| `15:295` | Ikon Kelola User | (37, 417) | 46×35 |
| `15:296` | Teks Kelola User | (110, 422) | 246×52 |
| `15:302` | Ikon Mata Pelajaran | (39, 483) | 41×41 |
| `15:297` | Teks Mata Pelajaran | (112, 491) | 246×52 |
| `15:304` | Ikon Kelola kelas | (42, 558) | 36×36 |
| `15:298` | Teks Kelola kelas | (108, 562) | 246×52 |
| `15:306` | Ikon Kelola Jadwal | (43, 635) | 36×36 |
| `15:299` | Teks Kelola Jadwal | (108, 638) | 246×52 |
| `15:308` | Ikon Laporan | (51, 706) | 29×29 |
| `15:300` | Teks Laporan | (108, 704) | 246×52 |
| `15:310` | Ikon Logout | (43, 771) | 37×37 |
| `15:301` | Teks Logout | (110, 773) | 97×45 |
| `24:135` | Frame chalkboard stray | (26, 31) | 47×38 |
| `24:51` | Tanggal | (393, 47) | 297×38 |
| `24:53` | Lonceng | (1010, 38) | 40×40 |
| `24:63` | Avatar topbar | (1084, 33) | 49×48 |
| `24:58` | Admin topbar | (1152, 26) | 218×79 |
| `24:60` | Panah profil | (1425, 48) | 23×46 |
| `24:67` | Garis topbar | (358, 115) | 1082×2 |

### 7.2 Header, Tab, Filter

| Node | Elemen | Posisi | Ukuran |
|---|---|---|---|
| `24:106` | Ikon header | (388, 125) | 99×99 |
| `24:69` | Judul halaman | (501, 138) | 487×64 |
| `24:116` | Tab Santri (aktif) | (416, 265) | 228×57 |
| `24:130` | Tab Guru | (644, 265) | 228×57 |
| `24:128` | Tab Admin | (872, 265) | 228×57 |
| `24:211` | Tombol + Tambah Santri | (1142, 265) | 228×57 |
| `24:132` | Ikon Santri | (470, 275) | 33×33 |
| `24:118` | Teks Santri | (520, 278) | 94×52 |
| `24:136` | Ikon Guru | (708, 281) | 32×27 |
| `24:124` | Teks Guru | (759, 279) | 94×52 |
| `24:142` | Ikon Admin | (928, 275) | 33×33 |
| `24:126` | Teks Admin | (973, 278) | 94×52 |
| `24:213` | Teks + Tambah Santri | (1180, 279) | 176×52 |
| `24:75` | Search box | (416, 360) | 471×51 |
| `24:155` | Ikon search | (429, 365) | 41×41 |
| `24:77` | Placeholder search | (491, 374) | 181×23 |
| `24:159` | Dropdown kelas | (907, 360) | 226×51 |
| `24:163` | Teks Semua Kelas | (936, 374) | 181×23 |
| `24:167` | Panah kelas | (1117, 374) | 23×46 |
| `24:161` | Dropdown status | (1153, 360) | 226×51 |
| `24:165` | Teks Semua Status | (1175, 374) | 181×23 |
| `24:170` | Panah status | (1359, 374) | 23×46 |

### 7.3 Panel Tabel

| Node | Elemen | Posisi | Ukuran |
|---|---|---|---|
| `24:71` | Panel tabel | (416, 437) | 963×525 |
| `24:173` | Header bg | (416, 437) | 963×77 |
| `24:189` | Penutup header | (416, 493) | 963×21 |
| `24:175` | Header NO | (457, 465) | 120×52 |
| `24:177` | Header Nama Santri | (529, 465) | 145×52 |
| `24:179` | Header Kelas | (778, 465) | 120×52 |
| `24:181` | Header Status | (935, 465) | 120×52 |
| `24:183` | Header QR Barcode | (1076, 465) | 120×52 |
| `24:185` | Header Aksi | (1262, 465) | 120×52 |
| `24:187` | Divider 1 | (421, 578) | 953×2 |
| `24:191` | Divider 2 | (421, 641) | 953×2 |
| `24:193` | Divider 3 | (421, 704) | 953×2 |
| `24:195` | Divider 4 | (421, 767) | 953×2 |
| `24:197` | Divider 5 | (421, 830) | 953×2 |
| `24:199` | Divider 6 | (421, 893) | 953×2 |

### 7.4 Baris Data

| Baris | No | Nama | Kelas | Badge Status | QR | Eye | Print | Edit bg/icon | Delete bg/icon |
|---|---|---|---|---|---|---|---|---|---|
| 1 | `24:201` (465,533) 24×34 | `993:234` (529,537) 246×52 | `24:205` (749,534) 158×34 | `24:209` (915,526) 115×42; `24:207` (945,532) 53×29 | `25:216` (1080,522) 51×51 | `25:233` (1085,528) 40×40 | `25:225` (1136,567) 44×44 | `25:268` (1234,523) 55×44; `25:236` (1245,528) 34×34 | `25:430` (1300,525) 55×44; `25:244` (1313,530) 33×33 |
| 2 | `25:432` (464,601) | `993:242` (529,601) | `25:436` (749,598) 158×34 | `25:438` (915,590) 115×42; `25:440` (933,598) 79×29 | `25:446` (1080,585) | `25:442` (1086,590) | `25:448` (1136,631) | `25:451` (1234,587); `25:453` (1245,593) | `25:456` (1302,587); `25:458` (1313,592) |
| 3 | `52:590` (464,659) | `993:240` (532,662) | `52:582` (749,660) 128×34 | `52:566` (915,650); `52:574` (949,662) | `51:554` (1080,648) | `51:544` (1085,653) | `51:528` (1136,694) | `51:487` (1234,650); `51:489` (1244,653) | `51:503` (1302,650); `51:525` (1313,656) |
| 4 | `52:592` (464,723) | `993:238` (535,725) | `52:584` (749,722) 128×34 | `52:570` (915,717); `52:580` (949,724) | `51:552` (1080,711) | `51:540` (1086,715) | `51:531` (1136,758) | `51:485` (1234,715); `51:492` (1245,720) | `51:501` (1305,713); `51:516` (1316,719) |
| 5 | `52:594` (464,785) | `993:236` (535,788) | `52:586` (749,784) 128×34 | `52:568` (914,777); `52:578` (949,784) | `51:550` (1080,773) | `51:556` (1085,780) | `51:534` (1136,822) | `51:474` (1234,783); `51:476` (1245,787) | `51:505` (1305,777); `51:507` (1316,783) |
| 6 | `52:596` (465,852) | `993:244` (537,851) | `52:588` (749,852) 128×34 | `52:572` (915,842); `52:576` (949,849) | `51:548` (1080,834) | `51:560` (1086,840) | `51:537` (1136,884) | `51:445` (1234,841); `51:465` (1244,846) | `51:439` (1305,840); `51:421` (1316,845) |

### 7.5 Pagination

| Node | Elemen | Posisi | Ukuran |
|---|---|---|---|
| `52:606` | Kotak 1 | (765, 909) | 35×33 |
| `52:608` | Kotak 2 | (807, 909) | 35×33 |
| `52:610` | Kotak 3 | (849, 909) | 35×33 |
| `52:612` | Kotak 4 | (891, 909) | 35×33 |
| `52:614` | Kotak 5 | (933, 909) | 35×33 |
| `52:628` | Kotak 6 | (975, 909) | 35×33 |
| `52:618` | Teks 1 | (811, 914) | 28×23 |
| `52:616` | Teks 2 | (853, 914) | 28×23 |
| `52:620` | Teks ... | (895, 909) | 28×23 |
| `52:630` | Teks 7 | (935, 913) | 28×23 |
| `52:622` | Panah | (790, 944) | 18×36 |
| `52:625` | Panah | (985, 908) | 18×36 |

## 8. Hubungan Antarkomponen

- **Sidebar aktif = Kelola User**: highlight `Rectangle 105` (`21:555`, y=401–472) menutupi area menu **Kelola User** (`15:296`, y=422), bukan Dashboard (y=346). Ini konsisten dengan judul halaman dan tab Santri.
- **Tab aktif Santri** (`24:116`) memakai fill hijau `#0c6b53`; Guru dan Admin putih dengan border; tombol **+ Tambah Santri** juga hijau. Tiga tab pertama bersambung (x 416, 644, 872), lalu jeda 42 px sebelum tombol tambah di x=1142.
- **Filter row** (search 471 px + dua dropdown 226 px) membentang tepat x=416–1379, sejajar lebar panel tabel (`24:71`, x=416–1379).
- **Setiap baris tabel** disusun dari beberapa sibling manual:
  - nomor (di dalam `Group 12`),
  - **nama santri (di luar `Group 12`)**,
  - kelas, badge background, teks status, QR image, eye icon, print icon, tombol edit, tombol hapus.
- **Eye icon menimpa QR image**: mis. baris 1 eye (`25:233`, x1085–1125, y528–568) berada di dalam area QR (`25:216`, x1080–1131, y522–573). Pola ini berulang di semua baris — perlu dikonfirmasi apakah memang overlay "lihat QR" atau penempatan yang salah.
- **Print icon** berada di kanan QR (x=1136), tetapi posisi vertikalnya sekitar 45–46 px lebih rendah dari QR image dan **melintasi divider baris** di semua baris.
- **Tombol aksi** selalu berpasangan: edit (bg kuning, ikon kuning) di x≈1234 dan delete (bg merah, ikon merah) di x≈1300–1305. Jarak horizontal antar tombol 11–16 px dan posisi vertikal tidak selalu sama.
- **Status badge** menggunakan warna semantik: hijau untuk Aktif, merah untuk Nonaktif.
- **Pagination** terdiri dari 6 kotak: panah sebelumnya, angka 1, 2, "…", 7, dan panah berikutnya.
- **Data admin** muncul dua kali (sidebar `15:284` dan topbar `24:58`) dengan teks identik.
- **Header konten** memakai ikon bulat tunggal `24:106` + judul `24:69`; tidak ada duplikat seperti pada Desktop - 2.

## 9. Temuan Masalah dan Ketidakkonsistenan

1. **Frame ikon stray di sidebar**: `24:135` (`fa-solid:chalkboard-teacher`, 47×38) berada di (26, 31), bertumpukan dengan ikon hamburger `15:285` (20, 26, 54×54), dan **tidak memiliki child**. `visible: true`, tetapi tanpa isi. Kemungkinan layer sisa/tertinggal.
2. **Nama santri di luar grup tabel**: enam node nama (`993:*`) adalah child langsung root, sedangkan seluruh isi baris lain berada di `Group 12`. Jika grup digeser/di-copy, nama berisiko tertinggal atau tidak sejajar.
3. **Print icon melintasi divider**: semua print icon (`25:225`, `25:448`, `51:528`, `51:531`, `51:534`, `51:537`) berada 45–46 px lebih rendah dari QR image, sehingga sebagian besar berada di area baris berikutnya dan menabrak garis divider (mis. baris 1: print y567–611 vs divider y578).
4. **Eye icon menimpa QR image** di seluruh baris. Perlu dipastikan ini overlay preview yang disengaja atau salah tumpuk.
5. **Pagination tidak konsisten**:
   - Panah `52:622` di (790, 944) 18×36 tidak berada di dalam kotak pertama (765–800, 909–942); secara koordinat menonjol ke kanan dan ke bawah, bahkan melewati batas bawah panel tabel (y=962) hingga y=980.
   - Panah `52:625` di (985, 908) 18×36 juga sedikit keluar dari kotak keenam (975–1010, 909–942).
   - Kotak pagination memakai stroke hitam `#000000` 1 px dan radius 2, berbeda dari border UI lain yang memakai `#dce2e7` dan radius 5–10.
   - Menampilkan angka **7** padahal tabel hanya menampilkan 6 baris; status ini belum dapat dipastikan (jumlah halaman vs jumlah data).
6. **Kontras tombol edit berpotensi rendah**: ikon `#fbbc05` di atas background `#fef3c7`. Rasio indikatif ±1.5:1, di bawah WCAG AA 4.5:1 untuk teks/ikon normal. Perlu verifikasi visual.
7. **Alignment kolom tabel tidak konsisten**:
   - Header "Kelas" di x=778, sedangkan isi kelas di x=749 (29 px lebih kiri).
   - Header "NO" di x=457, isi nomor di x=464–465.
   - Header "Status" di x=935, badge di x=914–915, teks status x=933–949.
   - Header "Aksi" di x=1262, tombol aksi membentang x=1234–1355.
8. **Lebar text box kelas berubah**: baris 1–2 memakai 158 px (`24:205`, `25:436`), baris 3–6 memakai 128 px (`52:582`, `52:584`, `52:586`, `52:588`) untuk teks yang sama.
9. **Posisi teks antarbaris bergeser**: nama santri x=529, 529, 532, 535, 535, 537; nomor x=464/465; kelas y=534, 598, 660, 722, 784, 852; baseline tidak seragam.
10. **Tombol aksi tidak sejajar**:
    - Background delete: x=1300 (baris 1), 1302 (baris 2–3), 1305 (baris 4–6).
    - Baris 5: edit y=783, delete y=777 (selisih 6 px).
    - Baris 4: edit y=715, delete y=713 (2 px).
    - Jarak edit–delete 11–16 px tidak konsisten.
11. **Panah dropdown filter keluar dari kotak**: `24:167` (1117, 374, 23×46) melampaui tepi kanan kotak kelas (berakhir x=1133) hingga x=1140 dan melampaui bawah kotak (411) hingga y=420. `24:170` juga melampaui kanan kotak status (1379) hingga 1382 dan bawah kotak hingga 420.
12. **Ketidakkonsistenan teks**:
    - `24:51` memiliki dua spasi sebelum "2026".
    - "Kelola kelas" memakai huruf k kecil, sedangkan "Kelola User" dan "Kelola Jadwal" kapital.
    - Judul `24:69` diakhiri elipsis "Admin..." — kemungkinan placeholder/terpotong; perlu konfirmasi copy final.
    - Semua nama santri sama ("Welly Zahra") — kemungkinan data dummy.
    - Kelas mayoritas "MUTAWASSIT A", hanya baris 2 "MUTAWASSIT B".
13. **Header tabel dan baris pertama berdekatan**: header bg berakhir y=514, teks header berakhir y=517 (3 px melewati background), sedangkan QR baris 1 mulai y=522.
14. **Group bounds vs panel**: `Group 12` berukuran 966×525 (x=416), sedangkan panel `24:71` berukuran 963×525; selisih 3 px di sisi kanan.
15. **Ukuran/alignment ikon sidebar tidak seragam**: 46×46, 46×35, 41×41, 36×36, 29×29, 37×37 dengan x 34–51; jarak vertikal menu 69–76 px.
16. **Posisi vertikal topbar tidak seragam**: tanggal y=47, lonceng y=38, avatar y=33, admin y=26, panah y=48.
17. **Tidak ada container/auto-layout** untuk sidebar, topbar, tab, filter, dan baris tabel; semua manual sehingga rawan drift seperti temuan di atas.

## 10. Informasi yang Belum Dapat Diverifikasi

- **Font size/family `15:284`, `24:58`, `24:69`** tidak dikembalikan lengkap oleh tool; `24:69` juga tidak mengembalikan `fontName`. Tidak disimpulkan.
- **Isi gambar** `image 6` (`15:287`, logo) dan enam QR image (`25:216`, `25:446`, `51:554`, `51:552`, `51:550`, `51:548`) tidak dapat dibaca dari metadata (hanya fill IMAGE).
- **Tampilan render visual** belum diperiksa; temuan seperti kontras ikon edit, tumpang tindih eye/QR, posisi print, panah pagination, dan potensi overflow teks perlu dicek lewat export/screenshot.
- **Interaksi/prototype** (tab, dropdown, search, tombol edit/hapus/print, pagination) tidak terlihat pada data layer yang diperiksa.
- **Binding variabel/style, komentar, dan anotasi Figma** belum diperiksa.
- **Arti angka "7" pada pagination** (jumlah halaman atau data) belum dapat dipastikan.
- **Status data** (dummy vs final) dan validitas isi tabel belum dapat dipastikan.
- **Vektor `24:146`** pada ikon Admin tidak mengembalikan data fill; perannya dalam ikon belum terverifikasi.

## 11. Status Audit

- Audit Desktop - 3 (`15:278`) selesai dilakukan secara **read-only** melalui FigCraft channel `design-1`.
- Koneksi FigCraft sempat terputus setelah pembacaan utama, lalu tersambung kembali; seluruh data struktur/teks/posisi sudah terbaca, dan verifikasi warna ikon sidebar/topbar serta seluruh ikon aksi berhasil diselesaikan setelah koneksi pulih.
- Tidak ada perubahan pada desain Figma maupun source code proyek.
- Audit selesai 3 dari 32 frame. Frame berikutnya: **Desktop - 4** (`22:10`).
