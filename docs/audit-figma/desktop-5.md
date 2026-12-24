# Audit Desain Figma — Kelola User / Tab Guru (`Desktop - 5`)

> Dokumentasi hasil audit read-only menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 5** (`51:78`) · Tanggal audit: 2026-12-20.
> Tidak ada perubahan yang dilakukan pada desain Figma maupun source code proyek.
> Pembacaan dilakukan per kelompok layer menggunakan `nodes(method: "get", maxDepth: 1)` dan `nodes(method: "get_batch", detail: "full")`.

## 1. Identitas Frame

| Atribut | Nilai |
|---|---|
| Nama | `Desktop - 5` |
| Node ID | `51:78` |
| Tipe | `FRAME` |
| Posisi di page | x = 3417, y = 1310 |
| Ukuran | 1440 × 1024 px |
| Fill | `#f9fafc` |
| Corner radius | 0 |
| Clips content | `true` |
| Jumlah child langsung | **136 node** |
| Distribusi child langsung | 40 `RECTANGLE`, 29 `FRAME`, 62 `TEXT`, 2 `VECTOR`, 2 `INSTANCE`, 1 `GROUP` |
| Total node diperiksa | **229 node unik** termasuk root (1 root + 136 child langsung + 92 node internal) |
| Kedalaman maksimum | 5 level di bawah root |
| Node tersembunyi | 0 — seluruh node `visible: true` |

## 2. Fungsi Halaman

Berdasarkan elemen yang ditemukan, `Desktop - 5` adalah halaman **Kelola User** pada dashboard admin TQA Darussalam, dengan **tab Guru aktif secara visual**:

- Judul halaman: **“Kelola User”**
- Subjudul: **“Kelola data santri, guru dan Admin...”**
- Tab: **Santri**, **Guru**, **Admin**
  - `Guru` memakai latar `#0c6b53` dengan teks dan ikon putih.
  - `Santri` dan `Admin` berlatar putih dengan border `#dce2e7` dan teks/ikon `#465362`.
- Tombol utama: **+ Tambah Guru**
- Toolbar:
  - Pencarian: **Cari Santri...**
  - Filter dropdown: **Semua Kelas** dan **Semua Status**
- Tabel:
  - Header: **NO, Nama Guru, NIP/NIK, Jenis Kelamin, Email, Status, Aksi**
  - Enam baris data contoh, semuanya bernama **Welly Zahra**, NIP **123456789**, jenis kelamin **Perempuan**, email **wellyzahra@gmail.com**, dengan status 5 **Aktif** dan 1 **Nonaktif**.
- Pagination di bawah tabel dengan tombol angka **1, 2, ..., 7** dan dua ikon panah.
- Sidebar kiri dengan highlight menu pada area **Kelola User**.
- Placeholder pencarian **“Cari Santri...”** tidak sesuai dengan tab **Guru** yang sedang aktif, header tabel **“Nama Guru”**, dan tombol **“+ Tambah Guru”**.

## 3. Struktur Layout dan Hierarki Parent-Child

### 3.1 Fakta Struktur Layer

- Root `51:78` memiliki **136 child langsung**.
- Sebagian besar elemen UI berada langsung di bawah root sebagai child absolut.
- **Satu-satunya `GROUP` langsung di root** adalah `Group 13` (`139:1269`, pagination). Di dalam ikon lonceng juga ada `GROUP` internal `51:115`.
- Total **66 node teks**: 62 teks child langsung root dan 4 teks di dalam `Group 13`.
- Terdapat **50 `FRAME`** termasuk root, **46 `RECTANGLE`**, **63 `VECTOR`**, **2 `INSTANCE`**, **2 `GROUP`**, dan **66 `TEXT`**.
- Tidak terlihat wrapper auto-layout; seluruh elemen diposisikan dengan koordinat absolut.
- Tidak ada node dengan `visible: false`, tetapi beberapa frame ikon memiliki **fill putih tersembunyi** (`visible: false`).
- Root memiliki `clipsContent: true`. Beberapa elemen berada di luar batas root atau melampaui frame induknya.
- Ditemukan **satu frame kosong**: `51:144` (`fa-solid:chalkboard-teacher`, 47×38) di (48, 8), bertumpuk dengan area ikon hamburger `51:85`.
- Ditemukan duplikasi struktur internal:
  - Panel tabel `993:140` dan `993:190` identik dan bertumpuk.
  - Background edit baris 2 `51:194` dan `51:243` identik.
  - Teks NIP baris 1 `993:220` dan `993:222` identik.
  - Ikon edit dan hapus baris 4–6 memiliki rantai frame bersarang beberapa level.

### 3.2 Pengelompokan Konseptual

1. **Sidebar** — x 0–380, y -43 sampai 1067; background hijau `#0c6b53`.
2. **Topbar** — area x 380–1470, garis pemisah di y=92.
3. **Header konten** — ikon bulat di (410, 102), judul di (523, 115).
4. **Tab dan tombol utama** — y 242–299.
5. **Toolbar filter** — y 337–388, dengan panah dropdown yang melampaui batas bawah hingga y=397.
6. **Panel tabel** — x 438–1401, y 414–939.
7. **Pagination** — di dalam panel, `Group 13` di (787, 885).

### 3.3 Pohon Hierarki Aktual

```text
Desktop - 5 (51:78, FRAME 1440×1024, 136 child langsung)
│
├─ [Sidebar — child langsung root]
│  ├─ Rectangle 104 (51:79) — background 380×1110 #0c6b53
│  ├─ qlementine-icons:user-16 (51:80, INSTANCE)
│  │  ├─ Vector (I51:80;14:14)
│  │  └─ Vector (I51:80;14:15)
│  ├─ icon-park-solid:round (51:81, FRAME) → Vector (51:82)
│  ├─ TQA Darussalam (51:83)
│  ├─ Admin\nwellyzahra@gmail.com (51:84)
│  ├─ lucide:text-align-justify (51:85, FRAME) → Vector (51:86)
│  ├─ image 6 (51:87, RECTANGLE, fill IMAGE)
│  ├─ Rectangle 105 (51:88) — highlight #2dd4c0
│  ├─ Dashboard (51:89)
│  ├─ boxicons:dashboard-alt-filled (51:90, FRAME)
│  │  ├─ Vector (51:91)
│  │  ├─ Vector (51:92)
│  │  ├─ Vector (51:93)
│  │  └─ Vector (51:94)
│  ├─ Vector (51:95) — ikon Kelola User
│  ├─ Kelola User (51:96)
│  ├─ Mata Pelajaran (51:97)
│  ├─ Kelola kelas (51:98)
│  ├─ Kelola Jadwal (51:99)
│  ├─ Laporan (51:100)
│  ├─ Logout (51:101)
│  ├─ eos-icons:storage-class (51:102, FRAME) → Vector (51:103)
│  ├─ fluent:conference-room-24-filled (51:104, FRAME) → Vector (51:105)
│  ├─ ant-design:schedule-filled (51:106, FRAME) → Vector (51:107)
│  ├─ fluent-mdl2:c-r-m-report (51:108, FRAME) → Vector (51:109)
│  └─ basil:logout-solid (51:110, FRAME)
│     ├─ Vector (51:111)
│     └─ Vector (51:112)
│
├─ [Stray frame — child langsung root]
│  └─ fa-solid:chalkboard-teacher (51:144, FRAME kosong)
│
├─ [Topbar — child langsung root]
│  ├─ Kamis, 15 Oktober  2026 (51:113)
│  ├─ akar-icons:bell (51:114, FRAME) → Group (51:115)
│  │  ├─ Vector (51:116)
│  │  └─ Vector (51:117)
│  ├─ Admin\nwellyzahra@gmail.com (51:118)
│  ├─ weui:arrow-outlined (51:119, FRAME) → Vector (51:120)
│  ├─ qlementine-icons:user-16 (51:121, INSTANCE)
│  │  ├─ Vector (I51:121;14:14)
│  │  └─ Vector (I51:121;14:15)
│  └─ Rectangle 128 (51:122) — garis pemisah topbar
│
├─ [Header konten — child langsung root]
│  ├─ icon-park-solid:round (51:131, FRAME)
│  │  ├─ Vector (51:132) — lingkaran #e5f4f1
│  │  └─ Vector (51:133) — glyph #0c6b53
│  └─ Kelola User\nKelola data santri, guru dan Admin... (51:123)
│
├─ [Tab — child langsung root]
│  ├─ Rectangle 143 (51:134) — tab Santri
│  ├─ Rectangle 145 (51:137) — tab Guru aktif
│  ├─ Rectangle 144 (51:136) — tab Admin
│  ├─ Rectangle 155 (51:135) — tombol + Tambah Guru
│  ├─ Santri (51:138), Guru (51:140), Admin (51:141), + Tambah Guru (51:139)
│  ├─ fa7-solid:children (51:142, FRAME) → Vector (51:143)
│  ├─ Vector (51:145) — ikon Guru, VECTOR lepas
│  └─ clarity:administrator-solid (51:146, FRAME)
│     ├─ Vector (51:147)
│     ├─ Vector (51:148)
│     ├─ Vector (51:149)
│     └─ Vector (51:150)
│
├─ [Toolbar — child langsung root]
│  ├─ Rectangle 102 (51:125) — search box
│  ├─ Rectangle 146 (51:126) — filter Semua Kelas
│  ├─ Rectangle 147 (51:127) — filter Semua Status
│  ├─ Cari Santri... (51:128)
│  ├─ Semua Kelas (51:129)
│  ├─ Semua Status (51:130)
│  ├─ basil:search-outline (51:151, FRAME) → Vector (51:152)
│  ├─ weui:arrow-outlined (51:153, FRAME) → Vector (51:154)
│  └─ weui:arrow-outlined (51:155, FRAME) → Vector (51:156)
│
├─ [Panel tabel — child langsung root]
│  ├─ Rectangle 179 (993:140) — panel
│  ├─ Rectangle 182 (993:190) — panel duplikat
│  ├─ Rectangle 148 (51:157) — header bg radius 10
│  ├─ Rectangle 149 (51:158) — strip header radius 0
│  ├─ Header teks: 51:159, 51:160, 51:161, 51:163, 52:634, 52:632, 51:164
│  ├─ Divider: 51:165, 51:166, 51:167, 51:168, 51:169, 51:170
│  ├─ Status bg: 52:638, 51:177, 51:178, 54:730, 54:734, 54:738
│  ├─ Status teks: 51:179, 52:640, 51:180, 54:732, 54:736, 54:740
│  ├─ Edit bg: 51:193; 51:194 + 51:243 (duplikat); 51:251; 51:249; 51:245; 51:247
│  ├─ Delete bg: 51:195; 51:196; 51:286; 51:292; 51:290; 51:288
│  ├─ Isi baris 1:
│  │  ├─ No 51:171; Nama 993:196; NIP 993:220 + 993:222; JK 993:208
│  │  ├─ (tidak ada node email)
│  │  ├─ Edit icon 51:197 → Vector 51:198
│  │  └─ Delete icon 51:201 → Vector 51:202
│  ├─ Isi baris 2:
│  │  ├─ No 51:172; Nama 993:204; NIP 993:232; JK 993:212; Email 993:182
│  │  ├─ Edit icon 51:199 → Vector 51:200
│  │  └─ Delete icon 51:203 → Vector 51:204
│  ├─ Isi baris 3:
│  │  ├─ No 54:678; Nama 993:202; NIP 993:230; JK 993:210; Email 993:184
│  │  ├─ Edit icon 51:222 → Vector 51:223
│  │  └─ Delete icon 51:265 → Vector 51:266
│  ├─ Isi baris 4:
│  │  ├─ No 54:681; Nama 993:200; NIP 993:228; JK 993:216; Email 993:186
│  │  ├─ Edit icon 51:210
│  │  │  ├─ Vector 51:211
│  │  │  └─ fe:edit 51:213
│  │  │     ├─ Vector 51:214
│  │  │     └─ fe:edit 51:216
│  │  │        ├─ Vector 51:217
│  │  │        └─ fe:edit 51:219 → Vector 51:220
│  │  └─ Delete icon 51:253
│  │     ├─ Vector 51:254
│  │     └─ fluent:delete-32-filled 51:256
│  │        ├─ Vector 51:257
│  │        └─ fluent:delete-32-filled 51:259
│  │           ├─ Vector 51:260
│  │           └─ fluent:delete-32-filled 51:262 → Vector 51:263
│  ├─ Isi baris 5:
│  │  ├─ No 54:683; Nama 993:198; NIP 993:226; JK 993:214; Email 993:188
│  │  ├─ Edit icon 51:234 → 51:236 → 51:238 → 51:240
│  │  │  dengan Vector 51:235, 51:237, 51:239, 51:241
│  │  └─ Delete icon 51:277 → 51:279 → 51:281 → 51:283
│  │     dengan Vector 51:278, 51:280, 51:282, 51:284
│  ├─ Isi baris 6:
│  │  ├─ No 54:685; Nama 993:206; NIP 993:224; JK 993:218; Email 993:194
│  │  ├─ Edit icon 51:225 → 51:227 → 51:229 → 51:231
│  │  │  dengan Vector 51:226, 51:228, 51:230, 51:232
│  │  └─ Delete icon 51:268 → 51:270 → 51:272 → 51:274
│  │     dengan Vector 51:269, 51:271, 51:273, 51:275
│  └─ Group 13 (139:1269) — pagination
│     ├─ Rectangle 106 (54:650)
│     ├─ Rectangle 174 (54:654) + teks “1” (54:667)
│     ├─ Rectangle 175 (54:656) + teks “2” (54:669)
│     ├─ Rectangle 176 (54:658) + teks “...” (54:671)
│     ├─ Rectangle 177 (54:660) + teks “7” (54:673)
│     ├─ Rectangle 178 (54:662)
│     ├─ weui:arrow-outlined (54:664) → Vector (54:665)
│     └─ weui:arrow-outlined (54:675) → Vector (54:676)
```

## 4. Identitas Visual dan Tipografi

### 4.1 Tipografi

Seluruh teks yang mengembalikan data font memakai **Poppins**. Semua 66 node teks memakai `lineHeight: AUTO`, `letterSpacing: 0%`, dan `textTruncation: DISABLED`. Sebanyak 61 teks memakai `textAutoResize: NONE`; 5 teks email tabel memakai `textAutoResize: WIDTH_AND_HEIGHT`.

| Penggunaan | Node | Font/Weight | Ukuran | Warna |
|---|---|---|---|---|
| Nama sistem sidebar | `51:83` | Poppins SemiBold | 25 | `#ffffff` |
| Menu sidebar | `51:89`, `51:96`, `51:97`, `51:98`, `51:99`, `51:100`, `51:101` | Poppins SemiBold | 21 | `#ffffff` |
| Admin sidebar | `51:84` | Poppins SemiBold | tidak dikembalikan | `#ffffff` |
| Tanggal topbar | `51:113` | Poppins SemiBold | 24 | `#182433` |
| Admin topbar | `51:118` | Poppins SemiBold | tidak dikembalikan | `#182433` |
| Judul halaman | `51:123` | tidak dikembalikan | tidak dikembalikan | `#182433` |
| Placeholder pencarian/filter | `51:128`, `51:129`, `51:130` | Poppins Medium | 16 | `#647182` |
| Tab dan tombol tambah | `51:138`, `51:139`, `51:140`, `51:141` | Poppins SemiBold | 19 | `#465362` / `#ffffff` |
| Header tabel | `51:159`, `51:160`, `51:161`, `51:163`, `52:634`, `52:632`, `51:164` | Poppins Bold | 17 | `#0c6b53` |
| Nomor baris | `51:171` | Poppins SemiBold | 15 | `#182433` |
| Nomor baris lainnya | `51:172`, `54:678`, `54:681`, `54:683`, `54:685` | Poppins SemiBold | 16 | `#182433` |
| Nama, NIP, jenis kelamin | `993:196`, `993:198`, `993:200`, `993:202`, `993:204`, `993:206`, `993:208`, `993:210`, `993:212`, `993:214`, `993:216`, `993:218`, `993:220`, `993:222`, `993:224`, `993:226`, `993:228`, `993:230`, `993:232` | Poppins SemiBold | 16 | `#182433` |
| Email tabel | `993:182`, `993:184`, `993:186`, `993:188`, `993:194` | Poppins Bold | 17 | `#000000` |
| Status Aktif/Nonaktif | `51:179`, `52:640`, `51:180`, `54:732`, `54:736`, `54:740` | Poppins SemiBold | 18 | `#096147` / `#a51f23` |
| Nomor pagination | `54:667`, `54:669`, `54:671`, `54:673` | Poppins Medium | 18 | `#182433` |

Catatan: `51:123` tidak mengembalikan `fontName` maupun `fontSize`; `51:84` dan `51:118` tidak mengembalikan `fontSize`.

### 4.2 Palet Warna

| Peran | Warna |
|---|---|
| Background frame | `#f9fafc` |
| Sidebar | `#0c6b53` |
| Highlight menu aktif | `#2dd4c0` |
| Permukaan putih / teks putih | `#ffffff` |
| Teks utama | `#182433` |
| Teks/ikon sekunder | `#465362` |
| Placeholder | `#647182` |
| Border tab, search, dan dropdown | `#dce2e7` |
| Garis topbar | `#dce2e7` |
| Background header tabel | `#f1f7f5` |
| Divider tabel | `#e9edf0` |
| Lingkaran ikon header | `#e5f4f1` |
| Glyph header, tombol, tab aktif | `#0c6b53` |
| Badge Aktif | bg `#e6f8ec`, teks `#096147` |
| Badge Nonaktif | bg `#fee2e2`, teks `#a51f23` |
| Tombol edit | bg `#fef3c7`, ikon `#fbbc05` |
| Tombol hapus | bg `#fee2e2`, ikon `#a51f23` |
| Shadow panel | `#61b55c80`, opacity 0.5 |
| Teks email tabel | `#000000` |
| Stroke tombol pagination | `#000000` |
| Fill tersembunyi frame ikon | `#ffffff` (`visible: false`) |

### 4.3 Radius, Border, dan Efek

- Root: radius **0**, fill `#f9fafc`, `clipsContent: true`.
- Background sidebar `51:79`: radius **5**, fill `#0c6b53`, tanpa stroke.
- Highlight sidebar `51:88`: radius **5**, fill `#2dd4c0`, tanpa stroke.
- Tab tidak aktif `51:134`, `51:136`: radius **7**, fill `#ffffff`, stroke `#dce2e7` 1 px.
- Tab aktif `51:137`: radius **7**, fill dan stroke `#0c6b53`.
- Tombol `+ Tambah Guru` `51:135`: radius **7**, fill `#0c6b53`, tanpa stroke.
- Search dan filter `51:125`, `51:126`, `51:127`: radius **10**, fill `#ffffff`, stroke `#dce2e7` 1 px.
- Panel tabel `993:140` dan `993:190`: radius **10**, fill `#ffffff`, tanpa stroke, `DROP_SHADOW` radius 4 px warna `#61b55c80`, opacity 0.5, offset (0, 4) — **dua panel identik bertumpuk**.
- Header tabel `51:157`: radius **10**, fill `#f1f7f5`; ditambah strip `51:158` radius **0**, fill `#f1f7f5`.
- Divider tabel: tinggi 2 px, radius **5**, fill `#e9edf0`.
- Badge status: radius **7**, ukuran 115×42.
- Tombol edit/hapus: radius **5**, ukuran 55×44, fill dan stroke sewarna.
- Tombol pagination: radius **2**, ukuran 35×33, fill `#ffffff`, stroke `#000000` 1 px.
- Garis topbar `51:122`: tinggi 2 px, radius **0**, fill `#dce2e7`.
- Ikon tidak memiliki radius; beberapa frame ikon memakai stroke putih/sekunder dengan ketebalan berbeda.

## 5. Inventaris Komponen

### 5.1 Sidebar dan Topbar

| Node ID | Nama | Tipe | Ukuran | Keterangan |
|---|---|---|---|---|
| `51:79` | Rectangle 104 | RECTANGLE | 380×1110 | Background sidebar `#0c6b53`, radius 5, posisi (0, -43) |
| `51:80` | qlementine-icons:user-16 | INSTANCE | 61×55 | 2 vector putih `I51:80;14:14`, `I51:80;14:15` |
| `51:81` | icon-park-solid:round | FRAME | 69×69 | Child vector `51:82` putih |
| `51:85` | lucide:text-align-justify | FRAME | 54×54 | Child `51:86`, stroke putih, weight 5 |
| `51:87` | image 6 | RECTANGLE | 98×63 | Fill `IMAGE`, isi tidak terbaca |
| `51:88` | Rectangle 105 | RECTANGLE | 345×71 | Highlight `#2dd4c0`, radius 5 |
| `51:90` | boxicons:dashboard-alt-filled | FRAME | 46×46 | 4 vector putih |
| `51:95` | Vector | VECTOR | 46×35 | Ikon Kelola User, fill putih |
| `51:102` | eos-icons:storage-class | FRAME | 41×41 | Child `51:103` |
| `51:104` | fluent:conference-room-24-filled | FRAME | 36×36 | Child `51:105` |
| `51:106` | ant-design:schedule-filled | FRAME | 36×36 | Child `51:107` |
| `51:108` | fluent-mdl2:c-r-m-report | FRAME | 29×29 | Child `51:109` |
| `51:110` | basil:logout-solid | FRAME | 37×37 | 2 vector putih |
| `51:114` | akar-icons:bell | FRAME | 40×40 | Group `51:115`, 2 vector stroke `#465362`, weight 2 |
| `51:119` | weui:arrow-outlined | FRAME | 23×46 | Child `51:120` `#465362`; frame berada di luar batas kanan root |
| `51:121` | qlementine-icons:user-16 | INSTANCE | 49×48 | 2 vector `#0c6b53` |
| `51:122` | Rectangle 128 | RECTANGLE | 1082×2 | Garis topbar `#dce2e7` |
| `51:144` | fa-solid:chalkboard-teacher | FRAME | 47×38 | **Frame kosong**, posisi (48, 8), bertumpuk area hamburger |

### 5.2 Header, Tab, dan Toolbar

| Node ID | Nama | Tipe | Ukuran | Keterangan |
|---|---|---|---|---|
| `51:131` | icon-park-solid:round | FRAME | 99×99 | Child `51:132` lingkaran `#e5f4f1` dan `51:133` glyph `#0c6b53` |
| `51:134` | Rectangle 143 | RECTANGLE | 228×57 | Tab Santri, putih, stroke `#dce2e7`, radius 7 |
| `51:137` | Rectangle 145 | RECTANGLE | 228×57 | Tab Guru aktif, fill/stroke `#0c6b53`, radius 7 |
| `51:136` | Rectangle 144 | RECTANGLE | 228×57 | Tab Admin, putih, stroke `#dce2e7`, radius 7 |
| `51:135` | Rectangle 155 | RECTANGLE | 228×57 | Tombol `+ Tambah Guru`, `#0c6b53`, radius 7 |
| `51:142` | fa7-solid:children | FRAME | 33×33 | Ikon Santri, child `51:143` `#465362` |
| `51:145` | Vector | VECTOR | 32×27 | Ikon Guru `#ffffff`, bukan di dalam frame ikon |
| `51:146` | clarity:administrator-solid | FRAME | 33×33 | Ikon Admin, 3 vector `#465362` + `51:150` vector 33×33 tanpa fill/stroke |
| `51:125` | Rectangle 102 | RECTANGLE | 471×51 | Search box putih, stroke `#dce2e7`, radius 10 |
| `51:126` | Rectangle 146 | RECTANGLE | 226×51 | Dropdown Semua Kelas, radius 10 |
| `51:127` | Rectangle 147 | RECTANGLE | 226×51 | Dropdown Semua Status, radius 10 |
| `51:151` | basil:search-outline | FRAME | 41×41 | Child `51:152` `#465362` |
| `51:153` | weui:arrow-outlined | FRAME | 23×46 | Child `51:154` `#465362`; frame melewati batas dropdown |
| `51:155` | weui:arrow-outlined | FRAME | 23×46 | Child `51:156` `#465362`; frame melewati batas dropdown |

### 5.3 Panel Tabel, Aksi, dan Pagination

| Node ID | Nama | Tipe | Ukuran | Keterangan |
|---|---|---|---|---|
| `993:140` | Rectangle 179 | RECTANGLE | 963×525 | Panel putih radius 10 + drop shadow |
| `993:190` | Rectangle 182 | RECTANGLE | 963×525 | Panel duplikat identik dengan `993:140` |
| `51:157` | Rectangle 148 | RECTANGLE | 963×77 | Header bg `#f1f7f5`, radius 10 |
| `51:158` | Rectangle 149 | RECTANGLE | 963×21 | Strip header tambahan `#f1f7f5`, radius 0 |
| `51:165`–`51:170` | Rectangle 135 / 150–154 | RECTANGLE | 953×2 | Enam divider `#e9edf0`, radius 5 |
| `52:638`, `51:177`, `54:730`, `54:734`, `54:738` | Badge status Aktif | RECTANGLE | 115×42 | Fill `#e6f8ec`, radius 7 |
| `51:178` | Badge status Nonaktif | RECTANGLE | 115×42 | Fill `#fee2e2`, radius 7 |
| `51:193`, `51:194`, `51:243`, `51:251`, `51:249`, `51:245`, `51:247` | Background edit | RECTANGLE | 55×44 | Fill/stroke `#fef3c7`, radius 5; `51:194` dan `51:243` duplikat baris 2 |
| `51:195`, `51:196`, `51:286`, `51:292`, `51:290`, `51:288` | Background hapus | RECTANGLE | 55×44 | Fill/stroke `#fee2e2`, radius 5 |
| `51:197`, `51:199`, `51:222`, `51:210`, `51:234`, `51:225` | fe:edit | FRAME | 34×34 | Ikon edit; vector `#fbbc05`; `51:210`, `51:234`, `51:225` memiliki rantai frame bersarang |
| `51:201`, `51:203`, `51:265`, `51:253`, `51:277`, `51:268` | fluent:delete-32-filled | FRAME | 33×33 | Ikon hapus; vector `#a51f23`; `51:253`, `51:277`, `51:268` memiliki rantai frame bersarang |
| `139:1269` | Group 13 | GROUP | 245×36 | Pagination, berisi 6 kotak, 4 teks, 2 frame panah |
| `54:650`, `54:654`, `54:656`, `54:658`, `54:660`, `54:662` | Rectangle 106 / 174–178 | RECTANGLE | 35×33 | Kotak pagination putih, stroke `#000000`, radius 2 |
| `54:664` | weui:arrow-outlined | FRAME | 18×36 | Panah kiri, posisi (812, 921), child `54:665` |
| `54:675` | weui:arrow-outlined | FRAME | 18×36 | Panah kanan, posisi (1007, 885), child `54:676` |

## 6. Seluruh Teks

Total **66 node teks** ditemukan.

### 6.1 Sidebar, Topbar, Header, Tab, dan Toolbar

| Node ID | Teks | Font | Ukuran | Warna |
|---|---|---|---|---|
| `51:83` | `TQA Darussalam` | Poppins SemiBold | 25 | `#ffffff` |
| `51:84` | `Admin\nwellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#ffffff` |
| `51:89` | `Dashboard` | Poppins SemiBold | 21 | `#ffffff` |
| `51:96` | `Kelola User` | Poppins SemiBold | 21 | `#ffffff` |
| `51:97` | `Mata Pelajaran` | Poppins SemiBold | 21 | `#ffffff` |
| `51:98` | `Kelola kelas` | Poppins SemiBold | 21 | `#ffffff` |
| `51:99` | `Kelola Jadwal` | Poppins SemiBold | 21 | `#ffffff` |
| `51:100` | `Laporan` | Poppins SemiBold | 21 | `#ffffff` |
| `51:101` | `Logout` | Poppins SemiBold | 21 | `#ffffff` |
| `51:113` | `Kamis, 15 Oktober  2026` | Poppins SemiBold | 24 | `#182433` |
| `51:118` | `Admin\nwellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#182433` |
| `51:123` | `Kelola User\nKelola data santri, guru dan Admin...` | tidak dikembalikan | tidak dikembalikan | `#182433` |
| `51:138` | `Santri` | Poppins SemiBold | 19 | `#465362` |
| `51:139` | `+ Tambah Guru` | Poppins SemiBold | 19 | `#ffffff` |
| `51:140` | `Guru` | Poppins SemiBold | 19 | `#ffffff` |
| `51:141` | `Admin` | Poppins SemiBold | 19 | `#465362` |
| `51:128` | `Cari Santri...` | Poppins Medium | 16 | `#647182` |
| `51:129` | `Semua Kelas` | Poppins Medium | 16 | `#647182` |
| `51:130` | `Semua Status` | Poppins Medium | 16 | `#647182` |

### 6.2 Header Tabel

| Node ID | Teks | Font | Ukuran | Warna |
|---|---|---|---|---|
| `51:159` | `NO` | Poppins Bold | 17 | `#0c6b53` |
| `51:160` | `Nama Guru` | Poppins Bold | 17 | `#0c6b53` |
| `51:161` | `NIP/NIK` | Poppins Bold | 17 | `#0c6b53` |
| `51:163` | `Jenis \nKelamin` | Poppins Bold | 17 | `#0c6b53` |
| `52:634` | `Email` | Poppins Bold | 17 | `#0c6b53` |
| `52:632` | `Status` | Poppins Bold | 17 | `#0c6b53` |
| `51:164` | `Aksi` | Poppins Bold | 17 | `#0c6b53` |

### 6.3 Isi Baris Tabel

| Node ID | Teks | Lokasi baris | Font | Ukuran | Warna |
|---|---|---|---|---|---|
| `51:171` | `1` | Baris 1, NO | Poppins SemiBold | 15 | `#182433` |
| `51:172` | `2` | Baris 2, NO | Poppins SemiBold | 16 | `#182433` |
| `54:678` | `3` | Baris 3, NO | Poppins SemiBold | 16 | `#182433` |
| `54:681` | `4` | Baris 4, NO | Poppins SemiBold | 16 | `#182433` |
| `54:683` | `5` | Baris 5, NO | Poppins SemiBold | 16 | `#182433` |
| `54:685` | `6` | Baris 6, NO | Poppins SemiBold | 16 | `#182433` |
| `993:196` | `Welly Zahra` | Baris 1, Nama | Poppins SemiBold | 16 | `#182433` |
| `993:204` | `Welly Zahra` | Baris 2, Nama | Poppins SemiBold | 16 | `#182433` |
| `993:202` | `Welly Zahra` | Baris 3, Nama | Poppins SemiBold | 16 | `#182433` |
| `993:200` | `Welly Zahra` | Baris 4, Nama | Poppins SemiBold | 16 | `#182433` |
| `993:198` | `Welly Zahra` | Baris 5, Nama | Poppins SemiBold | 16 | `#182433` |
| `993:206` | `Welly Zahra` | Baris 6, Nama | Poppins SemiBold | 16 | `#182433` |
| `993:220` | `123456789` | Baris 1, NIP | Poppins SemiBold | 16 | `#182433` |
| `993:222` | `123456789` | Baris 1, NIP (duplikat) | Poppins SemiBold | 16 | `#182433` |
| `993:232` | `123456789` | Baris 2, NIP | Poppins SemiBold | 16 | `#182433` |
| `993:230` | `123456789` | Baris 3, NIP | Poppins SemiBold | 16 | `#182433` |
| `993:228` | `123456789` | Baris 4, NIP | Poppins SemiBold | 16 | `#182433` |
| `993:226` | `123456789` | Baris 5, NIP | Poppins SemiBold | 16 | `#182433` |
| `993:224` | `123456789` | Baris 6, NIP | Poppins SemiBold | 16 | `#182433` |
| `993:208` | `Perempuan` | Baris 1, JK | Poppins SemiBold | 16 | `#182433` |
| `993:212` | `Perempuan` | Baris 2, JK | Poppins SemiBold | 16 | `#182433` |
| `993:210` | `Perempuan` | Baris 3, JK | Poppins SemiBold | 16 | `#182433` |
| `993:216` | `Perempuan` | Baris 4, JK | Poppins SemiBold | 16 | `#182433` |
| `993:214` | `Perempuan` | Baris 5, JK | Poppins SemiBold | 16 | `#182433` |
| `993:218` | `Perempuan` | Baris 6, JK | Poppins SemiBold | 16 | `#182433` |
| `993:182` | `wellyzahra@gmail.com` | Baris 2, Email | Poppins Bold | 17 | `#000000` |
| `993:184` | `wellyzahra@gmail.com` | Baris 3, Email | Poppins Bold | 17 | `#000000` |
| `993:186` | `wellyzahra@gmail.com` | Baris 4, Email | Poppins Bold | 17 | `#000000` |
| `993:188` | `wellyzahra@gmail.com` | Baris 5, Email | Poppins Bold | 17 | `#000000` |
| `993:194` | `wellyzahra@gmail.com` | Baris 6, Email | Poppins Bold | 17 | `#000000` |
| `51:179` | `Aktif` | Baris 1, Status | Poppins SemiBold | 18 | `#096147` |
| `52:640` | `Aktif` | Baris 2, Status | Poppins SemiBold | 18 | `#096147` |
| `51:180` | `Nonaktif` | Baris 3, Status | Poppins SemiBold | 18 | `#a51f23` |
| `54:732` | `Aktif` | Baris 4, Status | Poppins SemiBold | 18 | `#096147` |
| `54:736` | `Aktif` | Baris 5, Status | Poppins SemiBold | 18 | `#096147` |
| `54:740` | `Aktif` | Baris 6, Status | Poppins SemiBold | 18 | `#096147` |

Tidak ada node email untuk baris 1.

### 6.4 Pagination

| Node ID | Teks | Font | Ukuran | Warna |
|---|---|---|---|---|
| `54:667` | `1` | Poppins Medium | 18 | `#182433` |
| `54:669` | `2` | Poppins Medium | 18 | `#182433` |
| `54:671` | `...` | Poppins Medium | 18 | `#182433` |
| `54:673` | `7` | Poppins Medium | 18 | `#182433` |

## 7. Ukuran dan Posisi Elemen Penting

Koordinat relatif root frame `Desktop - 5`.

### 7.1 Sidebar dan Topbar

| Node | Elemen | Posisi | Ukuran |
|---|---|---|---|
| `51:79` | Background sidebar | (0, -43) | 380×1110 |
| `51:85` | Hamburger | (42, 3) | 54×54 |
| `51:81` | Ikon bulat logo | (170, 80) | 69×69 |
| `51:87` | Logo gambar | (156, 74) | 98×63 |
| `51:83` | Teks TQA Darussalam | (96, 151) | 246×52 |
| `51:80` | Ikon user sidebar | (52, 226) | 61×55 |
| `51:84` | Admin sidebar | (130, 220) | 218×79 |
| `51:88` | Highlight menu | (13, 378) | 345×71 |
| `51:90` | Ikon Dashboard | (56, 316) | 46×46 |
| `51:89` | Teks Dashboard | (130, 323) | 246×52 |
| `51:95` | Ikon Kelola User | (59, 394) | 46×35 |
| `51:96` | Teks Kelola User | (132, 399) | 246×52 |
| `51:102` | Ikon Mata Pelajaran | (61, 460) | 41×41 |
| `51:97` | Teks Mata Pelajaran | (134, 468) | 246×52 |
| `51:104` | Ikon Kelola kelas | (64, 535) | 36×36 |
| `51:98` | Teks Kelola kelas | (130, 539) | 246×52 |
| `51:106` | Ikon Kelola Jadwal | (65, 612) | 36×36 |
| `51:99` | Teks Kelola Jadwal | (130, 615) | 246×52 |
| `51:108` | Ikon Laporan | (73, 683) | 29×29 |
| `51:100` | Teks Laporan | (130, 681) | 246×52 |
| `51:110` | Ikon Logout | (65, 748) | 37×37 |
| `51:101` | Teks Logout | (132, 750) | 246×52 |
| `51:113` | Tanggal | (415, 24) | 297×38 |
| `51:114` | Lonceng | (1032, 15) | 40×40 |
| `51:121` | Avatar topbar | (1106, 10) | 49×48 |
| `51:118` | Admin topbar | (1174, 3) | 218×79 |
| `51:119` | Panah topbar | (1447, 25) | 23×46 |
| `51:122` | Garis topbar | (380, 92) | 1082×2 |

### 7.2 Header, Tab, dan Toolbar

| Node | Elemen | Posisi | Ukuran |
|---|---|---|---|
| `51:131` | Ikon header | (410, 102) | 99×99 |
| `51:132` | Lingkaran ikon header (relatif `51:131`) | (8.25, 8.25) | 82.5×82.5 |
| `51:133` | Glyph header (relatif `51:131`) | (23, 27) | 54×42 |
| `51:123` | Judul halaman | (523, 115) | 487×64 |
| `51:134` | Tab Santri | (438, 242) | 228×57 |
| `51:137` | Tab Guru | (666, 242) | 228×57 |
| `51:136` | Tab Admin | (894, 242) | 228×57 |
| `51:135` | Tombol + Tambah Guru | (1164, 242) | 228×57 |
| `51:142` | Ikon Santri | (492, 252) | 33×33 |
| `51:144` | Frame ikon kosong stray | (48, 8) | 47×38 |
| `51:145` | Vector ikon Guru | (730, 258) | 32×27 |
| `51:146` | Ikon Admin | (950, 252) | 33×33 |
| `51:125` | Search box | (438, 337) | 471×51 |
| `51:151` | Ikon search | (451, 342) | 41×41 |
| `51:128` | Placeholder Cari Santri... | (513, 351) | 181×23 |
| `51:126` | Filter Semua Kelas | (929, 337) | 226×51 |
| `51:129` | Teks Semua Kelas | (958, 351) | 181×23 |
| `51:153` | Panah filter Semua Kelas | (1139, 351) | 23×46 |
| `51:127` | Filter Semua Status | (1175, 337) | 226×51 |
| `51:130` | Teks Semua Status | (1197, 351) | 181×23 |
| `51:155` | Panah filter Semua Status | (1381, 351) | 23×46 |

### 7.3 Panel Tabel, Header, dan Pagination

| Node | Elemen | Posisi | Ukuran |
|---|---|---|---|
| `993:140`, `993:190` | Panel tabel identik | (438, 414) | 963×525 |
| `51:157` | Header tabel radius 10 | (438, 414) | 963×77 |
| `51:158` | Strip header tambahan | (438, 470) | 963×21 |
| `51:159` | Header NO | (458, 442) | 120×52 |
| `51:160` | Header Nama Guru | (507, 442) | 145×52 |
| `51:161` | Header NIP/NIK | (652, 442) | 120×52 |
| `51:163` | Header Jenis Kelamin | (745, 427) | 145×52 |
| `52:634` | Header Email | (950, 442) | 145×52 |
| `52:632` | Header Status | (1155, 444) | 145×52 |
| `51:164` | Header Aksi | (1284, 442) | 120×52 |
| `51:165` | Divider 1 | (443, 555) | 953×2 |
| `51:166` | Divider 2 | (443, 618) | 953×2 |
| `51:167` | Divider 3 | (443, 681) | 953×2 |
| `51:168` | Divider 4 | (443, 744) | 953×2 |
| `51:169` | Divider 5 | (443, 807) | 953×2 |
| `51:170` | Divider 6 | (443, 870) | 953×2 |
| `139:1269` | Group pagination | (787, 885) | 245×36 |
| `54:650` | Kotak pagination pertama | (787, 886) | 35×33 |
| `54:654` | Kotak pagination kedua | (829, 886) | 35×33 |
| `54:656` | Kotak pagination ketiga | (871, 886) | 35×33 |
| `54:658` | Kotak pagination keempat | (913, 886) | 35×33 |
| `54:660` | Kotak pagination kelima | (955, 886) | 35×33 |
| `54:662` | Kotak pagination keenam | (997, 886) | 35×33 |
| `54:667` | Teks “1” | (833, 891) | 28×23 |
| `54:669` | Teks “2” | (875, 891) | 28×23 |
| `54:671` | Teks “...” | (917, 886) | 28×23 |
| `54:673` | Teks “7” | (957, 890) | 28×23 |
| `54:664` | Frame panah kiri | (812, 921) | 18×36 |
| `54:675` | Frame panah kanan | (1007, 885) | 18×36 |

### 7.4 Isi Baris Data

#### Kolom kiri dan tengah

| Baris | NO | Nama | NIP/NIK | Jenis Kelamin | Email | Status (teks) |
|---|---|---|---|---|---|---|
| 1 | `51:171` (472, 509) 24×34 | `993:196` (507, 512) 246×52 | `993:220` **dan** `993:222` (636, 512) 246×52 | `993:208` (775, 511) 246×52 | **tidak ada node** | `51:179` (1164, 511) 53×29 `Aktif` |
| 2 | `51:172` (472, 576) 24×34 | `993:204` (507, 575) 246×52 | `993:232` (636, 576) 246×52 | `993:212` (775, 575) 246×52 | `993:182` (890, 570) 210×26 | `52:640` (1164, 573) 53×29 `Aktif` |
| 3 | `54:678` (472, 641) 24×34 | `993:202` (507, 638) 246×52 | `993:230` (640, 638) 246×52 | `993:210` (775, 639) 246×52 | `993:184` (890, 636) 210×26 | `51:180` (1146, 637) 79×29 `Nonaktif` |
| 4 | `54:681` (472, 703) 24×34 | `993:200` (507, 701) 246×52 | `993:228` (643, 702) 246×52 | `993:216` (777, 702) 246×52 | `993:186` (890, 701) 210×26 | `54:732` (1159, 700) 53×29 `Aktif` |
| 5 | `54:683` (473, 764) 24×34 | `993:198` (507, 764) 246×52 | `993:226` (643, 767) 246×52 | `993:214` (779, 765) 246×52 | `993:188` (890, 762) 210×26 | `54:736` (1164, 762) 53×29 `Aktif` |
| 6 | `54:685` (472, 828) 24×34 | `993:206` (507, 828) 246×52 | `993:224` (643, 828) 246×52 | `993:218` (779, 826) 246×52 | `993:194` (895, 825) 210×26 | `54:740` (1164, 825) 53×29 `Aktif` |

#### Badge dan tombol aksi

| Baris | Badge bg | Edit bg | Edit icon | Delete bg | Delete icon |
|---|---|---|---|---|---|
| 1 | `52:638` (1128, 502) 115×42 | `51:193` (1256, 500) 55×44 | `51:197` (1267, 505) 34×34 | `51:195` (1322, 502) 55×44 | `51:201` (1335, 507) 33×33 |
| 2 | `51:177` (1128, 566) 115×42 | `51:194` **dan** `51:243` (1256, 564) 55×44 | `51:199` (1267, 570) 34×34 | `51:196` (1324, 564) 55×44 | `51:203` (1335, 569) 33×33 |
| 3 | `51:178` (1128, 630) 115×42 | `51:251` (1256, 627) 55×44 | `51:222` (1266, 630) 34×34 | `51:286` (1324, 627) 55×44 | `51:265` (1335, 633) 33×33 |
| 4 | `54:730` (1128, 692) 115×42 | `51:249` (1256, 692) 55×44 | `51:210` (1267, 697) 34×34 | `51:292` (1327, 690) 55×44 | `51:253` (1338, 696) 33×33 |
| 5 | `54:734` (1128, 756) 115×42 | `51:245` (1256, 760) 55×44 | `51:234` (1267, 764) 34×34 | `51:290` (1327, 754) 55×44 | `51:277` (1338, 760) 33×33 |
| 6 | `54:738` (1128, 817) 115×42 | `51:247` (1256, 818) 55×44 | `51:225` (1266, 823) 34×34 | `51:288` (1327, 817) 55×44 | `51:268` (1338, 822) 33×33 |

## 8. Hubungan dan Alignment Antarkomponen

- **Sidebar**:
  - Highlight `51:88` (13, 378–358, 449) berada di area menu **Kelola User** (`51:96`, x132–378, y399–451) dan ikonnya `51:95` (x59–105, y394–429).
  - Text box `Kelola User` melampaui batas bawah highlight sekitar **2 px** dan batas kanan highlight sekitar **20 px**.
  - Jarak horizontal highlight tidak simetris terhadap sidebar 380 px: kiri 13 px, kanan 22 px.
  - Warna teks putih `#ffffff` di atas highlight `#2dd4c0` memiliki rasio kontras indikatif sekitar **1,9:1** — perlu verifikasi visual.
- **Topbar**:
  - Tanggal x=415, ikon header x=410, tab/search/panel x=438, judul x=523 — tepi kiri tidak berada pada satu grid yang sama.
  - Garis topbar `51:122` x=380–1462 melampaui lebar frame 1440 sebesar 22 px dan terpotong oleh root.
  - Panah profil `51:119` x=1447–1470 berada **sepenuhnya di luar sisi kanan frame**.
  - Posisi vertikal elemen topbar bervariasi: admin y=3, avatar y=10, lonceng y=15, tanggal y=24, panah y=25.
- **Header konten**:
  - Ikon `51:131` x=410–509, y=102–201; judul `51:123` x=523–1010, y=115–179; jarak horizontal 14 px dari ikon.
- **Tab dan tombol**:
  - Tiga tab berurutan x=438–1122, masing-masing 228×57, y=242–299.
  - Tombol `+ Tambah Guru` berada di x=1164–1392, berjarak 42 px dari tab Admin.
  - Tab Guru aktif; teks/ikon tab lain berwarna `#465362` pada latar putih.
- **Toolbar**:
  - Search box x=438–909, filter Semua Kelas x=929–1155, Semua Status x=1175–1401; tinggi 51 px di y=337–388.
  - Panah `51:153` x=1139–1162 melampaui tepi kanan kotak Semua Kelas sebesar 7 px dan turun hingga y=397 (9 px di bawah kotak).
  - Panah `51:155` x=1381–1404 melampaui tepi kanan kotak Semua Status sebesar 3 px.
- **Panel tabel**:
  - Panel x=438–1401, y=414–939; lebar 963, tinggi 525.
  - Header bg berakhir di y=491; divider pertama di y=555; divider terakhir di y=870; footer tersisa 69 px.
  - Jarak antardivider baris 63 px; tekstur isi baris tidak mengikuti ritme yang sama.
  - Group pagination x=787–1032 berpusat di x=909.5, sedangkan pusat panel x=919.5 — selisih 10 px ke kiri.
- **Ketidaksejajaran kolom tabel** (berdasarkan bounds text box):
  - `NO`: header x=458 vs isi x=472/473.
  - `Nama Guru`: header x=507 vs isi x=507 (selaras).
  - `NIP/NIK`: header x=652 vs isi x=636–643.
  - `Jenis Kelamin`: header x=745 vs isi x=775–779.
  - `Email`: header x=950 vs isi x=890/895.
  - `Status`: header x=1155 vs badge x=1128; teks status x=1146, 1159, 1164.
  - `Aksi`: header x=1284–1404 vs tombol edit x=1256–1311 dan hapus x=1322–1382; sisi kanan text box header Aksi melewati tepi panel x=1401 sebesar 3 px.
- **Ritme vertikal baris tabel**:
  - `NO`: y 509, 576, 641, 703, 764, 828.
  - `Nama`: y 512, 575, 638, 701, 764, 828.
  - `Email`: y —, 570, 636, 701, 762, 825.
  - `Status`: y 511, 573, 637, 700, 762, 825.
  - Tombol hapus: x 1322 (baris 1), 1324 (baris 2–3), 1327 (baris 4–6).
  - Badge status: y 502, 566, 630, 692, 756, 817; tombol edit: y 500, 564, 627, 692, 760, 818.
- **Pagination**:
  - Kotak pertama dan terakhir tidak memiliki teks; kotak kedua–kelima memiliki label `1`, `2`, `...`, `7`.
  - Panah kiri `54:664` berada di (812, 921), di bawah baris tombol dan melampaui batas bawah panel y=939 hingga y=957.
  - Panah kanan `54:675` berada di (1007, 885), menimpa area kotak terakhir.
  - Frame panah 18×36 memiliki vector anak yang melewati bounds frame: x=14.379 + 10.701 = 25.08 > 18; y=27.735 + 19.455 = 47.19 > 36. Frame menggunakan `clipsContent: true`.

## 9. Temuan Masalah dan Ketidakkonsistenan

### 9.1 Temuan Terkonfirmasi dari Metadata

1. **Panel tabel duplikat**: `993:140` dan `993:190` sama-sama `RECTANGLE` 963×525 di (438, 414), fill `#ffffff`, radius 10, dan memiliki `DROP_SHADOW` identik. Keduanya `visible: true`.
2. **Background edit baris 2 duplikat**: `51:194` dan `51:243` identik di (1256, 564), 55×44, `#fef3c7`, radius 5.
3. **Teks NIP baris 1 duplikat**: `993:220` dan `993:222` sama-sama “123456789” di (636, 512), 246×52.
4. **Email baris 1 tidak ada**: hanya 5 node email ditemukan untuk 6 baris; baris 1 tidak memiliki node email sama sekali.
5. **Rantai frame ikon bersarang pada baris 4–6**:
   - Edit: `51:210` → `51:213` → `51:216` → `51:219`; `51:234` → `51:236` → `51:238` → `51:240`; `51:225` → `51:227` → `51:229` → `51:231`.
   - Hapus: `51:253` → `51:256` → `51:259` → `51:262`; `51:277` → `51:279` → `51:281` → `51:283`; `51:268` → `51:270` → `51:272` → `51:274`.
   - Setiap rantai berisi 4 frame dan 4 vector duplikat pada posisi lokal (0, 0), semuanya `visible: true`.
6. **Frame kosong stray**: `51:144` (`fa-solid:chalkboard-teacher`) di (48, 8), 47×38, tanpa child, berada di area hamburger `51:85` (42, 3, 54×54). Ikon tab Guru justru berupa `VECTOR` lepas `51:145` di (730, 258).
7. **Tipografi email tabel berbeda dari isi tabel lain**:
   - Email: Poppins **Bold 17**, warna `#000000`, `textAutoResize: WIDTH_AND_HEIGHT`, ukuran box 210×26.
   - Isi tabel lain: Poppins SemiBold 16, warna `#182433`, `textAutoResize: NONE`, ukuran box 246×52.
   - Posisi email x=890/895, sedangkan header Email x=950.
8. **Ukuran font nomor baris tidak konsisten**: `51:171` (baris 1) berukuran 15, sedangkan nomor baris lain 16.
9. **Posisi horizontal isi baris bergeser**:
   - NIP x=636 (baris 1–2), 640 (baris 3), 643 (baris 4–6).
   - Jenis kelamin x=775 (baris 1–3), 777 (baris 4), 779 (baris 5–6).
   - Email x=890 untuk baris 2–5 dan x=895 untuk baris 6.
   - Nomor baris 5 x=473, baris lain x=472.
10. **Posisi vertikal isi dan tombol tidak seragam**:
    - Jarak antardivider konsisten 63 px, tetapi posisi teks, badge, dan tombol di dalam baris bergeser beberapa piksel (rincian pada bagian 7.4).
    - Tombol hapus x=1322, 1324, lalu 1327.
    - Teks `Aktif` baris 4 x=1159, sedangkan baris 1, 2, 5, 6 x=1164.
11. **Alignment kolom header vs isi tidak konsisten**: hanya kolom `Nama Guru` yang sama-sama dimulai di x=507; kolom `NO`, `NIP/NIK`, `Jenis Kelamin`, `Email`, `Status`, dan `Aksi` memiliki selisih posisi text box.
12. **Header tabel berpotensi melampaui area header/panel**:
    - Sebagian besar header y=442 dengan tinggi 52 → berakhir y=494, sedangkan background header berakhir y=491.
    - Header `Status` y=444 → berakhir y=496.
    - Header `Jenis \nKelamin` memakai dua baris dan berada di y=427.
    - Text box `Aksi` x=1284–1404 melampaui tepi kanan panel x=1401 sebesar 3 px.
13. **Header background terdiri dari dua lapisan**: `51:157` (radius 10) dan `51:158` (radius 0, y=470–491). Ini dapat merupakan cara menutup sudut bawah header, tetapi tetap merupakan struktur berlapis yang perlu verifikasi visual.
14. **Arrow dropdown melampaui kotak**:
    - `51:153` x=1139–1162 pada box yang berakhir x=1155; y=351–397 pada box yang berakhir y=388.
    - `51:155` x=1381–1404 pada box yang berakhir x=1401.
15. **Garis topbar melewati lebar frame**: `51:122` x=380, width=1082 → x=1462, 22 px di luar root.
16. **Panah profil topbar berada di luar frame**: `51:119` x=1447–1470, sementara lebar root 1440 dan root `clipsContent: true`.
17. **Pagination tidak konsisten dengan UI lain**:
    - Kotak memakai stroke `#000000` dan radius 2, berbeda dari border UI umumnya `#dce2e7` dengan radius 5–10.
    - Kotak pertama dan terakhir kosong; label `1`, `2`, `...`, `7` menempati kotak kedua–kelima.
    - Panah kiri `54:664` berada di bawah baris tombol dan keluar dari batas bawah panel; panah kanan `54:675` menimpa kotak terakhir.
18. **Ketidakkonsistenan copy dan data**:
    - Placeholder `Cari Santri...` tidak sesuai dengan tab Guru aktif dan header `Nama Guru`.
    - Subjudul memakai `Admin` kapital di tengah kalimat.
    - Tanggal memakai dua spasi: `Kamis, 15 Oktober  2026`.
    - Menu memakai `Kelola kelas` dengan huruf k kecil.
    - Semua 6 baris memakai nama, NIP, jenis kelamin, dan email yang sama; hanya status yang berbeda satu baris.
    - Pagination menampilkan angka `7`, sementara data contoh hanya 6 baris.
19. **Tidak ada container/auto-layout untuk baris tabel**: hampir seluruh elemen langsung berada di root; setiap baris tidak dibungkus group/komponen reusable. Ini menjelaskan banyak drift posisi dan duplikasi layer.
20. **Ukuran dan posisi ikon sidebar bervariasi**: 29×29 hingga 46×46; posisi x 56–73, y 316–748; jarak vertikal label menu 66–76 px.

### 9.2 Potensi Masalah Visual yang Belum Diverifikasi

1. **Potensi double shadow panel** akibat dua panel identik `993:140` dan `993:190` beserta drop shadow masing-masing.
2. **Potensi teks/ikon tampak lebih tebal/berat** akibat layer duplikat (`993:222`, `51:243`, dan rantai ikon bersarang), meskipun secara metadata identik.
3. **Potensi clipping/overflow**:
   - Panah profil topbar `51:119` seluruhnya di luar batas kanan frame; vector anak `51:120` juga melewati bounds frame induknya.
   - Panah dropdown `51:153`, `51:155`, panah pagination `54:664`, `54:675`, dan vector anaknya memiliki koordinat yang melewati bounds frame 18×36/23×46 dengan `clipsContent: true`.
   - Panah kiri pagination `54:664` melampaui batas bawah panel tabel.
   - Text box header `Aksi` dan header tabel lain berpotensi meluap dari area header/panel.
4. **Potensi kontras rendah**:
   - Ikon edit `#fbbc05` di atas background `#fef3c7` — rasio indikatif sekitar **1,5:1**.
   - Teks putih di atas highlight sidebar `#2dd4c0` — rasio indikatif sekitar **1,9:1**.
5. **Potensi tampilan header `Jenis \nKelamin`**: dua baris dalam text box 145×52, dengan spasi sebelum newline; perlu verifikasi apakah spasi/baris tampak sesuai.
6. **Komposisi logo**: `51:81` (170, 80, 69×69) dan `51:87` (156, 74, 98×63) saling menumpuk area. Perlu konfirmasi apakah komposisi ini disengaja.
7. **Highlight sidebar dan teks `Kelola User`**: text box 2 px melewati highlight di bawah dan 20 px di kanan; perlu verifikasi apakah glyph benar-benar keluar/terlihat bermasalah.
8. **Frame kosong `51:144`**: meskipun kosong, posisinya bertumpuk dengan hamburger; perlu verifikasi apakah ini sisa impor atau placeholder ikon yang gagal membawa child.
9. **Ikon tab Guru sebagai VECTOR lepas `51:145`** dan ikon Admin memiliki vector `51:150` tanpa fill/stroke; perlu verifikasi apakah komposisi ikon tampil sesuai.

## 10. Informasi yang Belum Dapat Diverifikasi

- **Font family dan font size `51:123`** (judul halaman) tidak dikembalikan FigCraft.
- **Font size `51:84` dan `51:118`** (Admin sidebar dan topbar) tidak dikembalikan; `fontName` Poppins SemiBold tersedia.
- **Properti alignment teks** (horizontal/vertical) tidak dikembalikan untuk node teks; perbandingan alignment pada bagian 8 berdasarkan bounds text box.
- **Isi gambar `51:87` (`image 6`)** tidak dapat dibaca dari metadata; hanya `fills: [{type: "IMAGE"}]`.
- **Render visual sebenarnya** belum diperiksa melalui screenshot/export: double shadow, tampilan duplikat teks/ikon, clipping panah, overflow header, alignment glyph, komposisi logo, dan kontras.
- **Interaksi/prototype** tidak terlihat pada data layer: pencarian, dropdown, tab, tombol tambah/edit/hapus, pagination, menu sidebar, dan topbar.
- **Variabel/style binding, komponen reusable, komentar/anotasi Figma, constraint, dan auto-layout** belum diperiksa.
- **Status data**: apakah enam baris identik adalah data dummy/final, alasan email baris 1 tidak ada, alasan duplikasi layer/teks, dan apakah angka `7` pada pagination adalah halaman terakhir atau jumlah data.
- **Catatan tool**: pembacaan awal `nodes(method: "get")` tanpa `maxDepth` mengalami auto-degrade/pemotongan (`_truncatedFromKB`), hanya mengembalikan sebagian child. Pembacaan dipecah menggunakan `maxDepth: 1` untuk daftar 136 child langsung, lalu `nodes(method: "get_batch", detail: "full")` per kelompok node untuk seluruh child internal.

## 11. Status Audit

- **Connection**: FigCraft terhubung pada channel **`design-1`**, ping berhasil (`connected: true`, latency 2 ms), file **TQA Darussalam (Copy)**, page **Page 1**.
- **Jumlah node berhasil diperiksa**: **229 node unik** — 1 root + 136 child langsung + 92 node internal.
  - Distribusi total: 50 `FRAME` (termasuk root), 46 `RECTANGLE`, 66 `TEXT`, 63 `VECTOR`, 2 `INSTANCE`, 2 `GROUP`.
- **Sudah diverifikasi**:
  - Identitas root dan seluruh child langsung.
  - Hierarki parent-child hingga kedalaman 5, termasuk isi `Group 13`, ikon, dan rantai frame bersarang.
  - Koordinat, ukuran, fill, stroke, radius, efek, tipografi yang dikembalikan, serta status visibilitas.
  - Duplikasi panel, background edit, NIP, rantai ikon bersarang, frame kosong, overflow bounds, dan ketidakkonsistenan posisi.
- **Belum diverifikasi**:
  - Tampilan render visual, clipping/overflow aktual, ketebalan/duplikasi visual, kontras final, isi gambar, alignment teks aktual, interaksi/prototype, binding variabel/style, komentar/anotasi, dan maksud data dummy/duplikat.
- **Perubahan**: tidak ada perubahan pada desain Figma maupun file aplikasi Laravel, Blade, CSS, JavaScript, atau database. Audit read-only tidak mengubah desain maupun source code.
- **Status dokumentasi**: **tersimpan** di `docs/audit-figma/desktop-5.md`; `point.md` diperbarui. Audit selesai **5 dari 32 frame**. Frame berikutnya: **Desktop - 6** (`51:345`).

## 12. Prioritas Perbaikan (Tingkat Keparahan dan Estimasi Usaha)

Skala yang dipakai:

- **Keparahan**: `P0` kritis/berpotensi membuat elemen utama tidak terlihat atau rusak berat; `P1` tinggi/berdampak jelas pada keterbacaan, struktur, atau konsistensi; `P2` sedang; `P3` rendah.
- **Estimasi usaha**: `Rendah` (perubahan lokal/penghapusan layer atau penyesuaian properti), `Sedang` (penataan beberapa komponen/kolom), `Tinggi` (refactor struktur menjadi komponen/auto-layout). Estimasi ini indikatif untuk tahap implementasi setelah verifikasi visual.

### 12.1 Temuan Terkonfirmasi dari Metadata

| Kode | Prioritas | Temuan | Node terkait | Alasan prioritas | Estimasi usaha |
|---|---|---|---|---|---|
| T-16 | **P0** | Panah profil topbar berada di luar frame | `51:119`, `51:120`, root `51:78` | Frame panah mulai x=1447 > lebar root 1440; root `clipsContent: true`; berisiko tidak terlihat | Rendah — verifikasi render lalu reposisikan ke dalam topbar |
| T-01 | **P1** | Panel tabel duplikat dengan drop shadow identik | `993:140`, `993:190` | Duplikasi layer besar; berpotensi double shadow dan menyulitkan maintenance | Rendah — hapus salah satu panel |
| T-04 | **P1** | Email baris 1 tidak ada | Baris 1, `993:196`, `993:208`, `51:179` | Data baris tidak lengkap; hanya 5 email untuk 6 baris | Rendah — konfirmasi data lalu tambahkan node email |
| T-05 | **P1** | Rantai frame/vector ikon edit dan hapus bersarang di baris 4–6 | `51:210`, `51:234`, `51:225`, `51:253`, `51:277`, `51:268` | 4 frame dan 4 vector duplikat per ikon; struktur membengkak dan berisiko stacking/export | Sedang — bersihkan anak bersarang dan jadikan satu ikon reusable |
| T-07 | **P1** | Tipografi dan posisi email tabel berbeda dari isi tabel lain | `993:182`, `993:184`, `993:186`, `993:188`, `993:194` | Bold 17 `#000000`, `WIDTH_AND_HEIGHT`, x=890/895 vs header x=950; tampak tidak konsisten | Rendah — samakan style dengan body SemiBold 16 `#182433` dan posisi kolom |
| T-11 | **P1** | Alignment kolom header vs isi tidak konsisten | Header `51:159`–`51:164`, `52:632`, `52:634`; isi baris terkait | Enam dari tujuh kolom tidak sejajar; mengganggu keterbacaan tabel | Sedang — tetapkan grid kolom dan ratakan semua text box |
| T-12 | **P1** | Text box header melewati area header/panel | `51:164` (sampai x=1404), header `51:159`–`51:162`, `52:632`, `52:634` | Text box Aksi 3 px melewati panel; text box header berakhir di y=494/496 vs bg y=491 | Rendah–Sedang — verifikasi overflow visual lalu sesuaikan bounds/alignment |
| T-14 | **P1** | Panah dropdown filter melampaui kotak | `51:153`, `51:155` | Sisi kanan melewati kotak 7 px dan 3 px; frame panah turun sampai y=397 vs kotak y=388 | Rendah — reposisikan dan perbaiki ukuran frame panah |
| T-17 | **P1** | Pagination tidak konsisten dan panah keluar dari baris/panel | `139:1269`, `54:650`–`54:662`, `54:664`, `54:675` | Stroke hitam/radius 2, kotak pertama–terakhir kosong, panah kiri di y=921–957 melampaui panel, panah kanan menimpa kotak terakhir | Sedang — desain ulang komponen pagination dan posisi panah |
| T-06 | **P2** | Frame kosong stray dan ikon Guru berupa vector lepas | `51:144`, `51:145`, `51:85` | Frame 47×38 kosong bertumpuk area hamburger; ikon Guru tidak dibungkus frame seperti tab lain | Rendah — hapus frame stray atau lengkapi strukturnya; bungkus ikon Guru konsisten |
| T-02 | **P2** | Background edit baris 2 duplikat | `51:194`, `51:243` | Dua background identik di posisi sama | Rendah — hapus salah satu |
| T-03 | **P2** | Teks NIP baris 1 duplikat | `993:220`, `993:222` | Dua teks identik di posisi sama, berpotensi tampak lebih tebal | Rendah — hapus salah satu |
| T-09 | **P2** | Posisi horizontal isi baris bergeser | NIP, JK, email, nomor baris | Selisih x 2–27 px antarbaris; tampak tidak rapi | Rendah — samakan x per kolom |
| T-10 | **P2** | Posisi vertikal isi/tombol dan x tombol hapus tidak seragam | Baris 1–6, `51:195`–`51:292`, badge/teks status | Drift beberapa piksel walau divider konsisten 63 px | Sedang — ratakan baseline atau gunakan satu pola baris |
| T-15 | **P2** | Garis topbar melewati lebar frame | `51:122` | Width 1082 dari x=380 → x=1462, 22 px di luar root | Rendah — kurangi lebar atau sesuaikan x |
| T-18 | **P2** | Ketidakkonsistenan copy dan data | `51:128`, `51:123`, `51:113`, `51:98`, data 6 baris, pagination | Placeholder `Cari Santri...` bertentangan dengan tab Guru; copy/data berulang; angka 7 vs 6 baris | Rendah — konfirmasi copy/data final lalu perbarui teks |
| T-19 | **P2** | Tidak ada container/auto-layout untuk baris tabel | Root `51:78`, baris 1–6 | 136 child langsung di root; menjadi akar drift posisi dan duplikasi | Tinggi — refactor bertahap menjadi komponen/auto-layout |
| T-08 | **P3** | Ukuran font nomor baris 1 berbeda | `51:171` vs `51:172` dkk. | 15 vs 16 px; dampak kecil tetapi tidak konsisten | Rendah — samakan ke 16 px |
| T-13 | **P3** | Header background terdiri dari dua lapisan | `51:157`, `51:158` | Bisa jadi workaround sudut membulat; belum tentu bug | Rendah — verifikasi visual sebelum disederhanakan |
| T-20 | **P3** | Ukuran dan posisi ikon sidebar bervariasi | Ikon sidebar `51:90`–`51:110` | Ukuran 29–46 px, x 56–73; tampak kurang seragam | Rendah — normalisasi ukuran/alignment ikon |

### 12.2 Potensi Masalah Visual yang Belum Diverifikasi

| Kode | Prioritas verifikasi | Temuan yang perlu diverifikasi | Node terkait | Dampak jika terbukti | Estimasi usaha |
|---|---|---|---|---|---|
| V-03 | **P0/P1 — verifikasi dulu** | Clipping/overflow panah, header, dan elemen di luar bounds | `51:119`, `51:120`, `51:153`, `51:155`, `54:664`, `54:675`, `51:164` | Elemen tidak terlihat, terpotong, atau keluar panel | Verifikasi: Rendah; perbaikan: Rendah–Sedang |
| V-04 | **P1 — verifikasi dulu** | Kontras rendah ikon edit dan teks sidebar aktif | `51:197` dkk. (`#fbbc05` di `#fef3c7`); `51:88` + `51:96` (`#ffffff` di `#2dd4c0`) | Keterbacaan/aksesibilitas menurun | Verifikasi: Rendah; perbaikan: Sedang |
| V-01 | **P1 — verifikasi dulu** | Double shadow akibat dua panel | `993:140`, `993:190` | Bayangan tampak lebih pekat dari desain lain | Verifikasi: Rendah; perbaikan: Rendah (hapus duplikat) |
| V-02 | **P2 — verifikasi dulu** | Tampilan teks/ikon duplikat tampak lebih tebal/berat | `993:222`, `51:243`, rantai ikon baris 4–6 | Tampilan visual berbeda dari elemen lain | Verifikasi: Rendah; perbaikan: Rendah–Sedang |
| V-07 | **P2 — verifikasi dulu** | Highlight sidebar beririsan dengan text box `Kelola User` | `51:88`, `51:96` | Teks tampak tidak terpusat atau keluar highlight | Verifikasi: Rendah; perbaikan: Rendah |
| V-05 | **P2 — verifikasi dulu** | Header `Jenis \nKelamin` dua baris dengan spasi sebelum newline | `51:163` | Spasi/baris tampak janggal atau tidak sejajar header lain | Verifikasi: Rendah; perbaikan: Rendah |
| V-09 | **P2 — verifikasi dulu** | Ikon Guru VECTOR lepas dan vector Admin tanpa fill/stroke | `51:145`, `51:150`, `51:146` | Ikon tampak hilang atau tidak konsisten | Verifikasi: Rendah; perbaikan: Rendah |
| V-06 | **P3 — verifikasi dulu** | Komposisi logo saling menumpuk area | `51:81`, `51:87` | Logo tampak bertumpuk tidak sesuai komposisi | Verifikasi: Rendah; perbaikan: Rendah |
| V-08 | **P3 — verifikasi dulu** | Keberadaan visual frame kosong stray | `51:144`, `51:85` | Meski kosong, struktur stray berisiko saat edit/export | Verifikasi: Rendah; perbaikan: Rendah |

### 12.3 Urutan Eksekusi yang Disarankan

1. **Verifikasi visual lebih dahulu** untuk V-03 (clipping/overflow), V-04 (kontras), dan V-01 (double shadow), karena statusnya belum terbukti dari metadata.
2. **Quick wins P0/P1 dengan usaha rendah**: T-16, T-01, T-04, T-07, T-14, T-12, serta pembersihan duplikat T-02/T-03.
3. **Perbaikan struktural P1**: T-05 (ikon bersarang), T-11 (grid kolom), T-17 (pagination), lalu T-19 sebagai refactor komponen/auto-layout bertahap.
4. **Konsistensi P2/P3**: T-06, T-09, T-10, T-15, T-18, T-08, T-13, T-20 setelah keputusan desain dan copy final.
