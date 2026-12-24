# Audit Desain Figma — Halaman Kelola User (`Desktop - 7`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 7** (`54:995`) · Tanggal audit: 2026-12-20.
> Tidak ada perubahan pada desain Figma maupun source code aplikasi.
> Pembacaan dilakukan menggunakan `nodes(method: "get")` dan `nodes(method: "get_batch")`; laporan disusun dari metadata FigCraft.

## 1. Identitas Frame

| Atribut | Nilai |
|---|---|
| Nama frame | `Desktop - 7` |
| Node ID | `54:995` |
| Tipe | `FRAME` |
| Posisi di page | x = 3417, y = -964 |
| Ukuran | 1440 × 1024 px |
| Fill | `#f9fafc` |
| Corner radius | 0 |
| Clips content | `true` |
| StrokeWeight | 1 (tidak ada `strokes` yang dikembalikan) |
| Efek/shadow | Tidak ada `effects` di root |
| Jumlah child langsung | **134 node** |
| Distribusi child langsung | 54 `TEXT`, 45 `RECTANGLE`, 31 `FRAME`, 2 `INSTANCE`, 2 `VECTOR` |
| Total node unik diperiksa | **215 node** (1 root + 134 child langsung + 80 node internal) |
| Kedalaman maksimum | 5 level di bawah root |
| Node tersembunyi | 0 — seluruh node `visible: true` |
| Hidden fill | 51 node memiliki fill `#ffffff` dengan `visible: false` |

Distribusi total 215 node: **50 `FRAME`** (1 root + 31 langsung + 18 internal), **45 `RECTANGLE`**, **54 `TEXT`**, **63 `VECTOR`** (2 langsung + 61 internal), **2 `INSTANCE`**, **1 `GROUP`**.

Rincian node internal (80): 48 node level-2 + 14 node level-3 + 12 node level-4 + 6 node level-5.

## 2. Fungsi Halaman

`Desktop - 7` adalah halaman **Kelola User (Manajemen Akun Admin)** pada panel admin Sistem Informasi Akademik TQA Darussalam. Struktur:

- **Sidebar kiri** (`54:996`, `#0c6b53`): logo/vektor + `image 6`, judul `TQA Darussalam`, akun (`qlementine-icons:user-16` + `Admin\nwellyzahra@gmail.com`), tombol hamburger, navigasi Dashboard, **Kelola User (aktif)**, Mata Pelajaran, Kelola kelas, Kelola Jadwal, Laporan, Logout.
- **Topbar**: tanggal `Kamis, 15 Oktober  2026`, ikon lonceng, `qlementine-icons:user-16`, teks akun admin, panah dropdown, dan garis pemisah.
- **Heading konten**: ikon halaman `icon-park-solid:round`, judul `Kelola User`, subjudul `Kelola data santri, guru dan Admin...`.
- **Tab & aksi**: tab `Santri`, `Guru`, `Admin` (aktif, hijau), tombol `+ Tambah Admin`.
- **Filter**: input `Cari Admin...`, dropdown `Semua Kelas`, dropdown `Semua Status`.
- **Tabel Kelola User**: header `NO`, `Nama Admin`, `Jenis Kelamin`, `Email`, `Status`, `Aksi`; 6 baris data (5 Aktif, 1 Nonaktif); aksi edit (ikon pensil) dan hapus (ikon tempat sampah).
- **Pagination**: tombol prev/next dan nomor `1`, `2`, `...`, `7`.

Halaman ini tidak memuat sidebar/header yang sama dengan Login/Pendaftaran (`Desktop - 1`/`Desktop - 6`), melainkan layout dashboard admin dengan sidebar hijau.

## 3. Struktur Layout dan Hierarki Parent-Child

### 3.1 Fakta Struktur Layer

- Root `54:995` memiliki **134 child langsung** — seluruh elemen sidebar, topbar, heading, tab, filter, tabel, aksi, dan pagination diletakkan langsung sebagai sibling tanpa container/auto-layout (`layoutMode` tidak dikembalikan).
- Satu-satunya `GROUP` adalah `54:1032` (isi ikon lonceng) di dalam frame `54:1031`.
- **2 instance**: `54:997` dan `54:1038`, keduanya `qlementine-icons:user-16`, masing-masing berisi 2 `VECTOR` (`I…;14:14`, `I…;14:15`).
- **31 frame langsung** (ikon, action frame, arrow) umumnya berisi 1–4 vector; pengecualian `54:1072` (`fa-solid:chalkboard-teacher`) **tidak memiliki child** dan bertumpuk dengan area hamburger `54:1002` — perilaku render-nya belum diverifikasi secara visual.
- Beberapa vector berdiri sendiri tanpa frame: `54:1012` (ikon Kelola User) dan `54:1073` (ikon tab Guru) — berbeda dari ikon lain yang dibungkus `FRAME`.
- **Frame bersarang empat lapis dengan satu vector identik di tiap lapis** pada ikon aksi baris 4–6: setiap frame `fe:edit`/`fluent:delete-32-filled` memiliki satu vector + satu frame sisipan yang berisi vector yang sama, berulang; total 4 vector identik per ikon (rincian rantai di bagian 5.9). Baris 1–3 hanya 1 frame + 1 vector.
- Root `clipsContent: true`. Elemen yang melampaui batas frame: sidebar `54:996` (x -22, y -20, 380×1110 → keluar kiri 22 px, atas 20 px, bawah 66 px), panah topbar `54:1036` (x 1425 + 23 = 1448 → keluar kanan 8 px), beberapa vector di dalam frame panah.
- **51 node hidden fill `#ffffff`**: 31 frame langsung + 2 instance + 18 frame bersarang. Ini adalah `visible: false` pada fill, bukan node tersembunyi.

### 3.2 Pengelompokan Konseptual

1. **Sidebar** — 23 child langsung: latar hijau, logo (frame + image), judul, akun, hamburger, highlight, 7 item menu + ikon, frame tanpa child `54:1072`.
2. **Topbar** — 6 child langsung: tanggal, lonceng (+group 2 vector), akun, panah, instance user, garis pemisah.
3. **Heading** — 2 child langsung: judul, ikon halaman (+2 vector).
4. **Tab & tombol** — 11 child langsung: 4 kotak (Santri/Guru/Admin/+Tambah Admin), 4 teks, 2 frame ikon, 1 vector bebas.
5. **Filter** — 9 child langsung: 3 kotak (search + 2 select), 3 teks, 3 frame ikon (search + 2 panah).
6. **Tabel** — 15 child langsung: kartu, header strip 2 lapis, 6 judul kolom, 6 garis pemisah baris.
7. **Baris data** — 56 child langsung: 19 teks sel, 6 latar status + 6 teks status, 7 latar edit, 6 latar hapus, 6 frame edit, 6 frame hapus.
8. **Pagination** — 12 child langsung: 6 kotak, 4 teks nomor, 2 frame panah.

### 3.3 Pohon Hierarki Aktual (ringkas)

```text
Desktop - 7 (54:995, FRAME 1440×1024, 134 child langsung)
│
├─ [SIDEBAR 23]
│  ├─ 54:996 RECTANGLE Rectangle 104 (-22,-20) 380×1110 #0c6b53 r5
│  ├─ 54:997 INSTANCE qlementine-icons:user-16 (28,249) 61×55
│  │  ├─ I54:997;14:14 VECTOR  └─ I54:997;14:15 VECTOR
│  ├─ 54:998 FRAME icon-park-solid:round (149,99) 69×69 → 54:999 VECTOR
│  ├─ 54:1000 TEXT TQA Darussalam (61,172) 246×52
│  ├─ 54:1001 TEXT Admin\nwellyzahra@gmail.com (110,247) 218×79
│  ├─ 54:1002 FRAME lucide:text-align-justify (20,26) 54×54 → 54:1003 VECTOR
│  ├─ 54:1004 RECTANGLE image 6 (135,92) 98×63 IMAGE
│  ├─ 54:1005 RECTANGLE Rectangle 105 (-9,401) 345×71 #2dd4c0 r5
│  ├─ 54:1006 TEXT Dashboard (108,346) 246×52
│  ├─ 54:1007 FRAME boxicons:dashboard-alt-filled (34,339) 46×46
│  │  ├─ 54:1008 VECTOR └─ 54:1009 VECTOR └─ 54:1010 VECTOR └─ 54:1011 VECTOR
│  ├─ 54:1012 VECTOR (37,417) 46×35 #ffffff  [tanpa frame induk]
│  ├─ 54:1013 TEXT Kelola User (110,422) 246×52
│  ├─ 54:1014 TEXT Mata Pelajaran (112,491) 246×52
│  ├─ 54:1019 FRAME eos-icons:storage-class (39,483) 41×41 → 54:1020 VECTOR
│  ├─ 54:1015 TEXT Kelola kelas (108,562) 246×52
│  ├─ 54:1021 FRAME fluent:conference-room-24-filled (42,558) 36×36 → 54:1022 VECTOR
│  ├─ 54:1016 TEXT Kelola Jadwal (108,638) 246×52
│  ├─ 54:1023 FRAME ant-design:schedule-filled (43,635) 36×36 → 54:1024 VECTOR
│  ├─ 54:1017 TEXT Laporan (108,704) 246×52
│  ├─ 54:1025 FRAME fluent-mdl2:c-r-m-report (51,706) 29×29 → 54:1026 VECTOR
│  ├─ 54:1018 TEXT Logout (110,773) 246×52
│  ├─ 54:1027 FRAME basil:logout-solid (43,771) 37×37 → 54:1028 VECTOR, 54:1029 VECTOR
│  └─ 54:1072 FRAME fa-solid:chalkboard-teacher (26,31) 47×38 [0 child / bertumpuk hamburger]
│
├─ [TOPBAR 6]
│  ├─ 54:1030 TEXT Kamis, 15 Oktober  2026 (393,47) 297×38
│  ├─ 54:1031 FRAME akar-icons:bell (1010,38) 40×40 → 54:1032 GROUP → 54:1033 VECTOR, 54:1034 VECTOR
│  ├─ 54:1035 TEXT Admin\nwellyzahra@gmail.com (1152,26) 218×79
│  ├─ 54:1036 FRAME weui:arrow-outlined (1425,48) 23×46 → 54:1037 VECTOR
│  ├─ 54:1038 INSTANCE qlementine-icons:user-16 (1084,33) 49×48
│  │  ├─ I54:1038;14:14 VECTOR └─ I54:1038;14:15 VECTOR
│  └─ 54:1039 RECTANGLE Rectangle 128 (358,115) 1082×2 #dce2e7
│
├─ [HEADING 2]
│  ├─ 54:1040 TEXT Kelola User\nKelola data santri, guru dan Admin... (501,138) 487×64
│  └─ 54:1059 FRAME icon-park-solid:round (388,125) 99×99 → 54:1060 VECTOR, 54:1061 VECTOR
│
├─ [TAB & TOMBOL 11]
│  ├─ 54:1062 RECTANGLE Rectangle 143 (416,265) 228×57 [tab Santri]
│  ├─ 54:1066 TEXT Santri (520,278) 94×52 → 54:1070 FRAME → 54:1071 VECTOR
│  ├─ 54:1065 RECTANGLE Rectangle 145 (644,265) 228×57 [tab Guru]
│  ├─ 54:1068 TEXT Guru (759,279) 94×52 → 54:1073 VECTOR (bebas)
│  ├─ 54:1064 RECTANGLE Rectangle 144 (872,265) 228×57 #0c6b53 [tab Admin aktif]
│  ├─ 54:1069 TEXT Admin (973,278) 94×52 → 54:1074 FRAME → 54:1075..1078 VECTOR
│  ├─ 54:1063 RECTANGLE Rectangle 155 (1142,265) 228×57 #0c6b53 [+ Tambah Admin]
│  └─ 54:1067 TEXT + Tambah Admin (1180,279) 176×52
│
├─ [FILTER 9]
│  ├─ 54:1053 RECTANGLE Rectangle 102 (416,360) 471×51 → 54:1079 FRAME → 54:1080 VECTOR
│  ├─ 54:1056 TEXT Cari Admin... (491,374) 181×23
│  ├─ 54:1054 RECTANGLE Rectangle 146 (907,360) 226×51 → 54:1081 FRAME → 54:1082 VECTOR
│  ├─ 54:1057 TEXT Semua Kelas (936,374) 181×23
│  ├─ 54:1055 RECTANGLE Rectangle 147 (1153,360) 226×51 → 54:1083 FRAME → 54:1084 VECTOR
│  └─ 54:1058 TEXT Semua Status (1175,374) 181×23
│
├─ [TABEL 15]
│  ├─ 54:1041 RECTANGLE Rectangle 132 (416,437) 963×525 #fff r10 DROP_SHADOW
│  ├─ 54:1085 RECTANGLE Rectangle 148 (416,437) 963×77 #f1f7f5 r10
│  ├─ 54:1086 RECTANGLE Rectangle 149 (416,493) 963×21 #f1f7f5
│  ├─ 54:1087 TEXT NO → 54:1088 TEXT Nama Admin → 54:1089 TEXT Jenis Kelamin
│  ├─ 54:1090 TEXT Email → 54:1092 TEXT Status → 54:1094 TEXT Aksi
│  └─ 54:1095..54:1100 RECTANGLE Rectangle 135/150/151/152/153/154 (421,578..893) 953×2 #e9edf0 r5
│
├─ [BARIS DATA 56]
│  ├─ Nomor: 54:1101..54:1106 TEXT "1".."6"
│  ├─ Nama: 993:150, 993:152, 993:154, 993:156, 993:158, 993:160 TEXT Welly Zahra
│  ├─ Jenis Kelamin: 993:162, 993:164, 993:166, 993:168, 993:170, 993:172 TEXT Perempuan
│  ├─ Email: 993:174 TEXT wellyzahra@gmail.com [hanya baris 1]
│  ├─ Status bg: 54:1138, 54:1134, 54:1139, 54:1135, 54:1136, 54:1137 RECTANGLE
│  ├─ Status text: 54:1140, 54:1141, 54:1145, 54:1142, 54:1143, 54:1144 TEXT
│  ├─ Edit bg: 54:1146, 54:1147, 54:1148(duplikat), 54:1152, 54:1151, 54:1149, 54:1150 RECTANGLE
│  ├─ Hapus bg: 54:1153, 54:1154, 54:1155, 54:1158, 54:1157, 54:1156 RECTANGLE
│  ├─ Edit frame: 54:1159→1160; 54:1161→1162; 54:1187→1188; 54:1163→{1164,1165→…→1170};
│  │              54:1179→{1180,1181→…→1186}; 54:1171→{1172,1173→…→1178}
│  └─ Hapus frame: 54:1189→1190; 54:1191→1192; 54:1217→1218; 54:1193→{1194,1195→…→1200};
│                  54:1209→{1210,1211→…→1216}; 54:1201→{1202,1203→…→1208}
│
└─ [PAGINATION 12]
   ├─ 54:1219 RECTANGLE Rectangle 106 (765,909) 35×33 prev → 54:1220 FRAME → 54:1221 VECTOR
   ├─ 54:1051 RECTANGLE Rectangle 174 + 54:1052 TEXT "1"
   ├─ 54:1049 RECTANGLE Rectangle 175 + 54:1050 TEXT "2"
   ├─ 54:1047 RECTANGLE Rectangle 176 + 54:1048 TEXT "..."
   ├─ 54:1045 RECTANGLE Rectangle 177 + 54:1046 TEXT "7"
   ├─ 54:1042 RECTANGLE Rectangle 178 (975,909) 35×33 next → 54:1043 FRAME → 54:1044 VECTOR
```

## 4. Identitas Visual dan Tipografi

### 4.1 Tipografi

Seluruh node teks yang mengembalikan font memakai **Poppins**. Semua 54 node teks memakai `textAutoResize: NONE`, `textTruncation: DISABLED`, `lineHeight: AUTO`, `letterSpacing: 0%`, dan **tidak ada** `textAlignHorizontal`/`textAlignVertical` yang dikembalikan.

| Penggunaan | Node ID | Font | Size | Warna |
|---|---|---|---|---|
| Brand sidebar | `54:1000` | Poppins SemiBold | 25 | `#ffffff` |
| Akun sidebar | `54:1001` | Poppins SemiBold | **tidak dikembalikan** | `#ffffff` |
| Menu sidebar | `54:1006`, `54:1013`–`54:1018` | Poppins SemiBold | 21 | `#ffffff` |
| Tanggal topbar | `54:1030` | Poppins SemiBold | 24 | `#182433` |
| Akun topbar | `54:1035` | Poppins SemiBold | **tidak dikembalikan** | `#182433` |
| Judul/subjudul halaman | `54:1040` | **tidak dikembalikan** | **tidak dikembalikan** | `#182433` |
| Tab (Santri/Guru/Admin) | `54:1066`, `54:1068`, `54:1069` | Poppins SemiBold | 19 | `#465362` / `#182433` / `#ffffff` |
| Tombol + Tambah Admin | `54:1067` | Poppins SemiBold | 19 | `#ffffff` |
| Placeholder/filter | `54:1056`, `54:1057`, `54:1058` | Poppins Medium | 16 | `#647182` |
| Header kolom tabel | `54:1087`–`54:1090`, `54:1092`, `54:1094` | Poppins Bold | 17 | `#0c6b53` |
| Nomor baris | `54:1101` | Poppins SemiBold | **15** | `#182433` |
| Nomor baris | `54:1102`–`54:1106` | Poppins SemiBold | 16 | `#182433` |
| Nama/Jenis/Email baris | `993:150`–`993:174` | Poppins SemiBold | 16 | `#182433` |
| Status Aktif | `54:1140`–`54:1144` | Poppins SemiBold | 18 | `#096147` |
| Status Nonaktif | `54:1145` | Poppins SemiBold | 18 | `#a51f23` |
| Pagination angka/teks | `54:1046`, `54:1048`, `54:1050`, `54:1052` | Poppins Medium | 18 | `#182433` (`54:1052` = `#647182`) |

### 4.2 Palet Warna

| Peran | Warna |
|---|---|
| Background root | `#f9fafc` |
| Sidebar bg, tab aktif, tombol Tambah, teks menu/putih, judul kolom | `#0c6b53` |
| Highlight menu aktif | `#2dd4c0` |
| Teks terang / ikon putih / kartu & input bg | `#ffffff` |
| Header strip tabel | `#f1f7f5` |
| Border input/tab, garis topbar, stroke tab | `#dce2e7` |
| Garis pemisah baris tabel | `#e9edf0` |
| Teks utama (tanggal, judul, data, angka) | `#182433` |
| Teks sekunder/placeholder/ikon tab & filter/panah | `#647182`, `#465362` |
| Status Aktif bg / teks | `#e6f8ec` / `#096147` |
| Status Nonaktif bg / teks | `#fee2e2` / `#a51f23` |
| Tombol edit bg / ikon | `#fef3c7` / `#fbbc05` |
| Tombol hapus bg / ikon | `#fee2e2` / `#a51f23` |
| Logo ring | `#e5f4f1` |
| Shadow kartu | `#61b55c80` (hijau, radius 4, offset y 4, opacity 0.5) |
| Border pagination prev/next | `#647182` |
| Border pagination angka | `#000000` |
| Border/nilai root | `#f9fafc` |

### 4.3 Radius, Border, dan Efek

- Root `54:995`: radius 0, fill `#f9fafc`, `clipsContent: true`, tanpa efek.
- Sidebar `54:996`: radius **5**, fill `#0c6b53`, tanpa stroke.
- Highlight menu `54:1005`: radius **5**, fill `#2dd4c0`.
- Input filter `54:1053`, `54:1054`, `54:1055`: radius **10**, fill `#ffffff`, stroke `#dce2e7` 1 px.
- Kartu tabel `54:1041`: radius **10**, fill `#ffffff`, **DROP_SHADOW** warna `#61b55c80`, radius 4, offset (0, 4), opacity 0.5.
- Header tabel `54:1085`: radius **10**, fill `#f1f7f5`; strip `54:1086`: tanpa radius, `#f1f7f5`.
- Tab `54:1062`/`54:1065`: radius **7**, fill `#ffffff`, stroke `#dce2e7`; tab aktif `54:1064`: radius **7**, fill & stroke `#0c6b53`; tombol `54:1063`: radius **7**, fill `#0c6b53`, tanpa stroke.
- Status bg `54:1134`–`54:1139`: radius **7**, tanpa stroke.
- Tombol edit `54:1146`–`54:1152`: radius **5**, fill & stroke `#fef3c7`; tombol hapus `54:1153`–`54:1158`: radius **5**, fill & stroke `#fee2e2`.
- Kotak pagination `54:1042`, `54:1045`, `54:1047`, `54:1049`, `54:1051`, `54:1219`: radius **2**, fill `#ffffff`; border prev/next `#647182`, angka `#000000`.
- Garis pemisah baris `54:1095`–`54:1100`: radius **5** pada tinggi 2 px, fill `#e9edf0`.
- Frame ikon/panah/instance: radius 0, fill `#ffffff` tersembunyi (`visible: false`).
- Efek: hanya `54:1041` yang memiliki `DROP_SHADOW`; node lain tidak mengembalikan `effects`.

## 5. Inventaris Komponen (Seluruh Node)

### 5.1 Root & Sidebar

| Node ID | Nama | Tipe | Posisi | Ukuran | Style/Keterangan |
|---|---|---|---|---|---|
| `54:995` | Desktop - 7 | FRAME | (page 3417, -964) | 1440×1024 | fill `#f9fafc`, r0, clip true, 134 child |
| `54:996` | Rectangle 104 | RECTANGLE | (-22, -20) | 380×1110 | fill `#0c6b53`, r5; keluar frame kiri 22/atas 20/bawah 66 |
| `54:997` | qlementine-icons:user-16 | INSTANCE | (28, 249) | 61×55 | hidden fill `#ffffff`, 2 vector |
| `54:998` | icon-park-solid:round | FRAME | (149, 99) | 69×69 | hidden fill `#ffffff`, clip true, child `54:999` |
| `54:1000` | TQA Darussalam | TEXT | (61, 172) | 246×52 | Poppins SemiBold 25 `#ffffff` |
| `54:1001` | Admin wellyzahra@gmail.com | TEXT | (110, 247) | 218×79 | Poppins SemiBold, fontSize tidak dikembalikan, `#ffffff` |
| `54:1002` | lucide:text-align-justify | FRAME | (20, 26) | 54×54 | hidden fill `#ffffff`, clip true, child `54:1003` |
| `54:1004` | image 6 | RECTANGLE | (135, 92) | 98×63 | fill `IMAGE` (isi tidak terbaca) |
| `54:1005` | Rectangle 105 | RECTANGLE | (-9, 401) | 345×71 | fill `#2dd4c0`, r5 |
| `54:1006` | Dashboard | TEXT | (108, 346) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| `54:1007` | boxicons:dashboard-alt-filled | FRAME | (34, 339) | 46×46 | hidden fill `#ffffff`, clip true, 4 vector |
| `54:1012` | Vector | VECTOR | (37, 417) | 46×35 | fill `#ffffff`, sw 0.03125; vector bebas tanpa frame |
| `54:1013` | Kelola User | TEXT | (110, 422) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| `54:1014` | Mata Pelajaran | TEXT | (112, 491) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| `54:1019` | eos-icons:storage-class | FRAME | (39, 483) | 41×41 | hidden fill `#ffffff`, clip true, child `54:1020` |
| `54:1015` | Kelola kelas | TEXT | (108, 562) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| `54:1021` | fluent:conference-room-24-filled | FRAME | (42, 558) | 36×36 | hidden fill `#ffffff`, clip true, child `54:1022` |
| `54:1016` | Kelola Jadwal | TEXT | (108, 638) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| `54:1023` | ant-design:schedule-filled | FRAME | (43, 635) | 36×36 | hidden fill `#ffffff`, clip true, child `54:1024` |
| `54:1017` | Laporan | TEXT | (108, 704) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| `54:1025` | fluent-mdl2:c-r-m-report | FRAME | (51, 706) | 29×29 | hidden fill `#ffffff`, clip true, child `54:1026` |
| `54:1018` | Logout | TEXT | (110, 773) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| `54:1027` | basil:logout-solid | FRAME | (43, 771) | 37×37 | hidden fill `#ffffff`, clip true, child `54:1028`, `54:1029` |
| `54:1072` | fa-solid:chalkboard-teacher | FRAME | (26, 31) | 47×38 | hidden fill `#ffffff`, clip true, **0 child**; bertumpuk dengan hamburger |

### 5.2 Topbar

| Node ID | Nama | Tipe | Posisi | Ukuran | Style/Keterangan |
|---|---|---|---|---|---|
| `54:1030` | Kamis, 15 Oktober 2026 | TEXT | (393, 47) | 297×38 | Poppins SemiBold 24 `#182433`; teks asli berisi dua spasi |
| `54:1031` | akar-icons:bell | FRAME | (1010, 38) | 40×40 | hidden fill `#ffffff`, clip true, child `54:1032` |
| `54:1035` | Admin wellyzahra@gmail.com | TEXT | (1152, 26) | 218×79 | Poppins SemiBold, fontSize tidak dikembalikan, `#182433` |
| `54:1036` | weui:arrow-outlined | FRAME | (1425, 48) | 23×46 | hidden fill `#ffffff`, clip true, child `54:1037`; tepi kanan 1448 > 1440 |
| `54:1038` | qlementine-icons:user-16 | INSTANCE | (1084, 33) | 49×48 | hidden fill `#ffffff`, 2 vector |
| `54:1039` | Rectangle 128 | RECTANGLE | (358, 115) | 1082×2 | fill `#dce2e7`, tanpa radius |

### 5.3 Heading

| Node ID | Nama | Tipe | Posisi | Ukuran | Style/Keterangan |
|---|---|---|---|---|---|
| `54:1040` | Kelola User Kelola data santri, guru dan Admin... | TEXT | (501, 138) | 487×64 | fill `#182433`; fontName & fontSize tidak dikembalikan |
| `54:1059` | icon-park-solid:round | FRAME | (388, 125) | 99×99 | hidden fill `#ffffff`, clip true, child `54:1060`, `54:1061` |

### 5.4 Tab & Tombol

| Node ID | Nama | Tipe | Posisi | Ukuran | Style/Keterangan |
|---|---|---|---|---|---|
| `54:1062` | Rectangle 143 | RECTANGLE | (416, 265) | 228×57 | fill `#ffffff`, stroke `#dce2e7`, r7 — tab Santri |
| `54:1066` | Santri | TEXT | (520, 278) | 94×52 | Poppins SemiBold 19 `#465362` |
| `54:1070` | fa7-solid:children | FRAME | (470, 275) | 33×33 | hidden fill `#ffffff`, clip true, child `54:1071` |
| `54:1065` | Rectangle 145 | RECTANGLE | (644, 265) | 228×57 | fill `#ffffff`, stroke `#dce2e7`, r7 — tab Guru |
| `54:1068` | Guru | TEXT | (759, 279) | 94×52 | Poppins SemiBold 19 `#182433` |
| `54:1073` | Vector | VECTOR | (708, 281) | 32×27 | fill `#182433`, sw 0.03125; vector bebas tanpa frame |
| `54:1064` | Rectangle 144 | RECTANGLE | (872, 265) | 228×57 | fill `#0c6b53`, stroke `#0c6b53`, r7 — tab Admin aktif |
| `54:1069` | Admin | TEXT | (973, 278) | 94×52 | Poppins SemiBold 19 `#ffffff` |
| `54:1074` | clarity:administrator-solid | FRAME | (928, 275) | 33×33 | hidden fill `#ffffff`, clip true, 4 vector |
| `54:1063` | Rectangle 155 | RECTANGLE | (1142, 265) | 228×57 | fill `#0c6b53`, tanpa stroke, r7 — tombol + Tambah Admin |
| `54:1067` | + Tambah Admin | TEXT | (1180, 279) | 176×52 | Poppins SemiBold 19 `#ffffff` |

### 5.5 Filter

| Node ID | Nama | Tipe | Posisi | Ukuran | Style/Keterangan |
|---|---|---|---|---|---|
| `54:1053` | Rectangle 102 | RECTANGLE | (416, 360) | 471×51 | fill `#ffffff`, stroke `#dce2e7`, r10 — search |
| `54:1079` | basil:search-outline | FRAME | (429, 365) | 41×41 | hidden fill `#ffffff`, clip true, child `54:1080` |
| `54:1056` | Cari Admin... | TEXT | (491, 374) | 181×23 | Poppins Medium 16 `#647182` |
| `54:1054` | Rectangle 146 | RECTANGLE | (907, 360) | 226×51 | fill `#ffffff`, stroke `#dce2e7`, r10 — select kelas |
| `54:1057` | Semua Kelas | TEXT | (936, 374) | 181×23 | Poppins Medium 16 `#647182` |
| `54:1081` | weui:arrow-outlined | FRAME | (1117, 374) | 23×46 | hidden fill `#ffffff`, clip true, child `54:1082`; kanan 1140 > box 1133 |
| `54:1055` | Rectangle 147 | RECTANGLE | (1153, 360) | 226×51 | fill `#ffffff`, stroke `#dce2e7`, r10 — select status |
| `54:1058` | Semua Status | TEXT | (1175, 374) | 181×23 | Poppins Medium 16 `#647182` |
| `54:1083` | weui:arrow-outlined | FRAME | (1359, 374) | 23×46 | hidden fill `#ffffff`, clip true, child `54:1084`; kanan 1382 > box 1379 |

### 5.6 Kartu, Header Tabel, dan Garis

| Node ID | Nama | Tipe | Posisi | Ukuran | Style/Keterangan |
|---|---|---|---|---|---|
| `54:1041` | Rectangle 132 | RECTANGLE | (416, 437) | 963×525 | fill `#ffffff`, r10, DROP_SHADOW `#61b55c80` r4 y4 op0.5 |
| `54:1085` | Rectangle 148 | RECTANGLE | (416, 437) | 963×77 | fill `#f1f7f5`, r10 — header strip |
| `54:1086` | Rectangle 149 | RECTANGLE | (416, 493) | 963×21 | fill `#f1f7f5`, tanpa radius — penutup sudut bawah |
| `54:1087` | NO | TEXT | (436, 465) | 120×52 | Poppins Bold 17 `#0c6b53` |
| `54:1088` | Nama Admin | TEXT | (485, 465) | 145×52 | Poppins Bold 17 `#0c6b53` |
| `54:1089` | Jenis Kelamin | TEXT | (672, 462) | 149×52 | Poppins Bold 17 `#0c6b53` |
| `54:1090` | Email | TEXT | (867, 460) | 151×52 | Poppins Bold 17 `#0c6b53` |
| `54:1092` | Status | TEXT | (1133, 467) | 145×52 | Poppins Bold 17 `#0c6b53` |
| `54:1094` | Aksi | TEXT | (1262, 465) | 120×52 | Poppins Bold 17 `#0c6b53` |
| `54:1095` | Rectangle 135 | RECTANGLE | (421, 578) | 953×2 | fill `#e9edf0`, r5 |
| `54:1096` | Rectangle 150 | RECTANGLE | (421, 641) | 953×2 | fill `#e9edf0`, r5 |
| `54:1097` | Rectangle 151 | RECTANGLE | (421, 704) | 953×2 | fill `#e9edf0`, r5 |
| `54:1098` | Rectangle 152 | RECTANGLE | (421, 767) | 953×2 | fill `#e9edf0`, r5 |
| `54:1099` | Rectangle 153 | RECTANGLE | (421, 830) | 953×2 | fill `#e9edf0`, r5 |
| `54:1100` | Rectangle 154 | RECTANGLE | (421, 893) | 953×2 | fill `#e9edf0`, r5 |

### 5.7 Baris Data (54 child langsung)

**Sel teks**

| Node ID | Teks | Posisi | Ukuran | Gaya |
|---|---|---|---|---|
| `54:1101` | 1 | (450, 532) | 24×34 | Poppins SemiBold **15** `#182433` |
| `54:1102` | 2 | (450, 599) | 24×34 | Poppins SemiBold 16 `#182433` |
| `54:1103` | 3 | (450, 664) | 24×34 | Poppins SemiBold 16 `#182433` |
| `54:1104` | 4 | (450, 726) | 24×34 | Poppins SemiBold 16 `#182433` |
| `54:1105` | 5 | (451, 787) | 24×34 | Poppins SemiBold 16 `#182433` |
| `54:1106` | 6 | (450, 851) | 24×34 | Poppins SemiBold 16 `#182433` |
| `993:150` | Welly Zahra | (485, 535) | 246×52 | Poppins SemiBold 16 `#182433` (baris 1) |
| `993:152` | Welly Zahra | (485, 599) | 246×52 | Poppins SemiBold 16 `#182433` (baris 2) |
| `993:154` | Welly Zahra | (485, 663) | 246×52 | Poppins SemiBold 16 `#182433` (baris 3) |
| `993:156` | Welly Zahra | (485, 726) | 246×52 | Poppins SemiBold 16 `#182433` (baris 4) |
| `993:158` | Welly Zahra | (485, 786) | 246×52 | Poppins SemiBold 16 `#182433` (baris 5) |
| `993:160` | Welly Zahra | (485, 850) | 246×52 | Poppins SemiBold 16 `#182433` (baris 6) |
| `993:162` | Perempuan | (691, 535) | 246×52 | Poppins SemiBold 16 `#182433` (baris 1) |
| `993:164` | Perempuan | (691, 598) | 246×52 | Poppins SemiBold 16 `#182433` (baris 2) |
| `993:166` | Perempuan | (691, 658) | 246×52 | Poppins SemiBold 16 `#182433` (baris 3) |
| `993:168` | Perempuan | (689, 723) | 246×52 | Poppins SemiBold 16 `#182433` (baris 4) |
| `993:170` | Perempuan | (691, 782) | 246×52 | Poppins SemiBold 16 `#182433` (baris 5) |
| `993:172` | Perempuan | (691, 846) | 246×52 | Poppins SemiBold 16 `#182433` (baris 6) |
| `993:174` | wellyzahra@gmail.com | (860, 534) | 246×52 | Poppins SemiBold 16 `#182433` (baris 1 saja) |

**Latar & teks Status**

| Node ID | Peran | Posisi | Ukuran | Style |
|---|---|---|---|---|
| `54:1138` | Bg Aktif baris 1 | (1106, 525) | 115×42 | `#e6f8ec`, r7 |
| `54:1134` | Bg Aktif baris 2 | (1106, 589) | 115×42 | `#e6f8ec`, r7 |
| `54:1139` | Bg Nonaktif baris 3 | (1106, 653) | 115×42 | `#fee2e2`, r7 |
| `54:1135` | Bg Aktif baris 4 | (1106, 715) | 115×42 | `#e6f8ec`, r7 |
| `54:1136` | Bg Aktif baris 5 | (1106, 779) | 115×42 | `#e6f8ec`, r7 |
| `54:1137` | Bg Aktif baris 6 | (1106, 840) | 115×42 | `#e6f8ec`, r7 |
| `54:1140` | Aktif baris 1 | (1142, 534) | 53×29 | Poppins SemiBold 18 `#096147` |
| `54:1141` | Aktif baris 2 | (1142, 596) | 53×29 | Poppins SemiBold 18 `#096147` |
| `54:1145` | Nonaktif baris 3 | (1124, 660) | 79×29 | Poppins SemiBold 18 `#a51f23` |
| `54:1142` | Aktif baris 4 | (1137, 723) | 53×29 | Poppins SemiBold 18 `#096147` |
| `54:1143` | Aktif baris 5 | (1142, 785) | 53×29 | Poppins SemiBold 18 `#096147` |
| `54:1144` | Aktif baris 6 | (1142, 848) | 53×29 | Poppins SemiBold 18 `#096147` |

**Latar & frame Aksi**

| Node ID | Peran | Posisi | Ukuran | Style |
|---|---|---|---|---|
| `54:1146` | Edit bg baris 1 | (1234, 523) | 55×44 | `#fef3c7`, stroke `#fef3c7`, r5 |
| `54:1147` | Edit bg baris 2 | (1234, 587) | 55×44 | `#fef3c7`, stroke `#fef3c7`, r5 |
| `54:1148` | Edit bg **duplikat** baris 2 | (1234, 587) | 55×44 | identik menumpuk `54:1147` |
| `54:1152` | Edit bg baris 3 | (1234, 650) | 55×44 | `#fef3c7`, stroke `#fef3c7`, r5 |
| `54:1151` | Edit bg baris 4 | (1234, 715) | 55×44 | `#fef3c7`, stroke `#fef3c7`, r5 |
| `54:1149` | Edit bg baris 5 | (1234, 783) | 55×44 | `#fef3c7`, stroke `#fef3c7`, r5 |
| `54:1150` | Edit bg baris 6 | (1234, 841) | 55×44 | `#fef3c7`, stroke `#fef3c7`, r5 |
| `54:1153` | Hapus bg baris 1 | (1300, 525) | 55×44 | `#fee2e2`, stroke `#fee2e2`, r5 |
| `54:1154` | Hapus bg baris 2 | (1302, 587) | 55×44 | `#fee2e2`, stroke `#fee2e2`, r5 |
| `54:1155` | Hapus bg baris 3 | (1302, 650) | 55×44 | `#fee2e2`, stroke `#fee2e2`, r5 |
| `54:1158` | Hapus bg baris 4 | (1305, 713) | 55×44 | `#fee2e2`, stroke `#fee2e2`, r5 |
| `54:1157` | Hapus bg baris 5 | (1305, 777) | 55×44 | `#fee2e2`, stroke `#fee2e2`, r5 |
| `54:1156` | Hapus bg baris 6 | (1305, 840) | 55×44 | `#fee2e2`, stroke `#fee2e2`, r5 |
| `54:1159` | fe:edit baris 1 | (1245, 528) | 34×34 | hidden fill `#ffffff`, clip true |
| `54:1161` | fe:edit baris 2 | (1245, 593) | 34×34 | hidden fill `#ffffff`, clip true |
| `54:1187` | fe:edit baris 3 | (1244, 653) | 34×34 | hidden fill `#ffffff`, clip true |
| `54:1163` | fe:edit baris 4 | (1245, 720) | 34×34 | hidden fill `#ffffff`, clip true, bersarang 4 lapis |
| `54:1179` | fe:edit baris 5 | (1245, 787) | 34×34 | hidden fill `#ffffff`, clip true, bersarang 4 lapis |
| `54:1171` | fe:edit baris 6 | (1244, 846) | 34×34 | hidden fill `#ffffff`, clip true, bersarang 4 lapis |
| `54:1189` | fluent:delete-32-filled baris 1 | (1313, 530) | 33×33 | hidden fill `#ffffff`, clip true |
| `54:1191` | fluent:delete-32-filled baris 2 | (1313, 592) | 33×33 | hidden fill `#ffffff`, clip true |
| `54:1217` | fluent:delete-32-filled baris 3 | (1313, 656) | 33×33 | hidden fill `#ffffff`, clip true |
| `54:1193` | fluent:delete-32-filled baris 4 | (1316, 719) | 33×33 | hidden fill `#ffffff`, clip true, bersarang 4 lapis |
| `54:1209` | fluent:delete-32-filled baris 5 | (1316, 783) | 33×33 | hidden fill `#ffffff`, clip true, bersarang 4 lapis |
| `54:1201` | fluent:delete-32-filled baris 6 | (1316, 845) | 33×33 | hidden fill `#ffffff`, clip true, bersarang 4 lapis |

### 5.8 Pagination

| Node ID | Nama | Tipe | Posisi | Ukuran | Style/Keterangan |
|---|---|---|---|---|---|
| `54:1219` | Rectangle 106 | RECTANGLE | (765, 909) | 35×33 | fill `#ffffff`, stroke `#647182`, r2 — prev |
| `54:1220` | weui:arrow-outlined | FRAME | (790, 944) | 18×36 | hidden fill `#ffffff`, clip true, child `54:1221` |
| `54:1051` | Rectangle 174 | RECTANGLE | (807, 909) | 35×33 | fill `#ffffff`, stroke `#000000`, r2 — "1" |
| `54:1052` | 1 | TEXT | (811, 914) | 28×23 | Poppins Medium 18 `#647182` |
| `54:1049` | Rectangle 175 | RECTANGLE | (849, 909) | 35×33 | fill `#ffffff`, stroke `#000000`, r2 — "2" |
| `54:1050` | 2 | TEXT | (853, 914) | 28×23 | Poppins Medium 18 `#182433` |
| `54:1047` | Rectangle 176 | RECTANGLE | (891, 909) | 35×33 | fill `#ffffff`, stroke `#000000`, r2 — "..." |
| `54:1048` | ... | TEXT | (895, 909) | 28×23 | Poppins Medium 18 `#182433` |
| `54:1045` | Rectangle 177 | RECTANGLE | (933, 909) | 35×33 | fill `#ffffff`, stroke `#000000`, r2 — "7" |
| `54:1046` | 7 | TEXT | (935, 913) | 28×23 | Poppins Medium 18 `#182433` |
| `54:1042` | Rectangle 178 | RECTANGLE | (975, 909) | 35×33 | fill `#ffffff`, stroke `#647182`, r2 — next |
| `54:1043` | weui:arrow-outlined | FRAME | (985, 908) | 18×36 | hidden fill `#ffffff`, clip true, child `54:1044` |

### 5.9 Node Internal (80 node)

**Vector/group sidebar & topbar (20 node)**

| Node ID | Parent | Tipe | Lokal | Ukuran | Style |
|---|---|---|---|---|---|
| `I54:997;14:14` | `54:997` | VECTOR | (19.0625, 13.75) | 22.875×20.625 | fill `#ffffff` |
| `I54:997;14:15` | `54:997` | VECTOR | (0, 0) | 61×55 | fill `#ffffff` |
| `54:999` | `54:998` | VECTOR | (5.75, 5.75) | 57.5×57.5 | fill `#ffffff`, stroke `#ffffff`, sw2 |
| `54:1003` | `54:1002` | VECTOR | (6.75, 11.25) | 40.5×31.5 | stroke `#ffffff`, sw5, tanpa fill |
| `54:1008` | `54:1007` | VECTOR | (24.92, 5.75) | 15.33×19.17 | fill `#ffffff`, sw1 |
| `54:1009` | `54:1007` | VECTOR | (5.75, 5.75) | 15.33×11.5 | fill `#ffffff`, sw1 |
| `54:1010` | `54:1007` | VECTOR | (24.92, 28.75) | 15.33×11.5 | fill `#ffffff`, sw1 |
| `54:1011` | `54:1007` | VECTOR | (5.75, 21.08) | 15.33×19.17 | fill `#ffffff`, sw1 |
| `54:1020` | `54:1019` | VECTOR | (3.42, 6.83) | 35.88×30.75 | fill `#ffffff`, sw1 |
| `54:1022` | `54:1021` | VECTOR | (6, 3) | 24×30 | fill `#ffffff`, sw1 |
| `54:1024` | `54:1023` | VECTOR | (2.25, 5.63) | 31.5×24.75 | fill `#ffffff`, sw0.015625 |
| `54:1026` | `54:1025` | VECTOR | (0, 0) | 27.19×27.19 | fill `#ffffff`, sw0.0078125 |
| `54:1028` | `54:1027` | VECTOR | (17.34, 6.55) | 13.1×23.9 | fill `#ffffff`, sw1 |
| `54:1029` | `54:1027` | VECTOR | (5.39, 12.11) | 18.67×12.76 | fill `#ffffff`, sw1 |
| `54:1032` | `54:1031` | GROUP | (6.67, 3.33) | 26.67×33.33 | — |
| `54:1033` | `54:1032` | VECTOR | (6.67, 8.33) | 26.67×28.33 | stroke `#465362`, sw2, tanpa fill |
| `54:1034` | `54:1032` | VECTOR | (16.67, 3.33) | 6.67×5 | stroke `#465362`, sw2, tanpa fill |
| `54:1037` | `54:1036` | VECTOR | (18.37, 35.44) | 13.67×24.86 | fill `#465362`, sw1; melewati batas frame 23×46 |
| `I54:1038;14:14` | `54:1038` | VECTOR | (15.3125, 12) | 18.375×18 | fill `#0c6b53` |
| `I54:1038;14:15` | `54:1038` | VECTOR | (0, 0) | 49×48 | fill `#0c6b53` |

**Vector heading, tab, filter, pagination (12 node)**

| Node ID | Parent | Tipe | Lokal | Ukuran | Style |
|---|---|---|---|---|---|
| `54:1060` | `54:1059` | VECTOR | (8.25, 8.25) | 82.5×82.5 | fill `#e5f4f1`, sw2 |
| `54:1061` | `54:1059` | VECTOR | (23, 27) | 54×42 | fill `#0c6b53`, sw0.03125 |
| `54:1071` | `54:1070` | VECTOR | (0.03, 3.3) | 32.17×26.41 | fill `#465362`, sw0.03125 |
| `54:1075` | `54:1074` | VECTOR | (7.95, 2.11) | 11×11 | fill `#ffffff`, sw0.5 |
| `54:1076` | `54:1074` | VECTOR | (1.83, 16.23) | 13.4×12.94 | fill `#ffffff`, sw0.5 |
| `54:1077` | `54:1074` | VECTOR | (14.43, 14.46) | 16.65×16.66 | fill `#ffffff`, sw0.5 |
| `54:1078` | `54:1074` | VECTOR | (0, 0) | 33×33 | tanpa fill, sw0.5 |
| `54:1080` | `54:1079` | VECTOR | (5.85, 5.85) | 29.76×29.75 | fill `#465362`, sw1 |
| `54:1082` | `54:1081` | VECTOR | (18.37, 35.44) | 13.67×24.86 | fill `#465362`, sw1; melewati batas frame |
| `54:1084` | `54:1083` | VECTOR | (18.37, 35.44) | 13.67×24.86 | fill `#465362`, sw1; melewati batas frame |
| `54:1044` | `54:1043` | VECTOR | (14.38, 27.74) | 10.7×19.45 | fill `#465362`, sw1; melewati batas frame 18×36 |
| `54:1221` | `54:1220` | VECTOR | (14.38, 27.74) | 10.7×19.45 | fill `#647182`, sw1; melewati batas frame |

**Ikon aksi baris 1–3 — 1 frame + 1 vector per ikon (6 node)**

| Node ID | Parent | Tipe | Lokal | Ukuran | Style |
|---|---|---|---|---|---|
| `54:1160` | `54:1159` | VECTOR | (5.67, 2.83) | 22.67×28.33 | fill `#fbbc05`, sw1 |
| `54:1162` | `54:1161` | VECTOR | (5.67, 2.83) | 22.67×28.33 | fill `#fbbc05`, sw1 |
| `54:1188` | `54:1187` | VECTOR | (5.67, 2.83) | 22.67×28.33 | fill `#fbbc05`, sw1 |
| `54:1190` | `54:1189` | VECTOR | (3.09, 2.06) | 26.81×28.88 | fill `#a51f23`, sw0.5 |
| `54:1192` | `54:1191` | VECTOR | (3.09, 2.06) | 26.81×28.88 | fill `#a51f23`, sw0.5 |
| `54:1218` | `54:1217` | VECTOR | (3.09, 2.06) | 26.81×28.88 | fill `#a51f23`, sw0.5 |

**Ikon aksi baris 4–6 — frame bersarang 4 lapis dengan 1 vector per lapis (42 node)**

Setiap rantai terdiri atas 4 frame bersarang (termasuk frame terluar) dan 4 vector; setiap vector memakai geometri & fill identik di lokal yang sama: edit `22.67×28.33 @ (5.67, 2.83)` fill `#fbbc05` sw1; hapus `26.81×28.88 @ (3.09, 2.06)` fill `#a51f23` sw0.5. Semua frame berukuran 34×34 (edit) / 33×33 (hapus) di lokal (0,0), hidden fill `#ffffff`, `clip: true`.

| Baris | Edit — rantai frame & vector | Hapus — rantai frame & vector |
|---|---|---|
| 4 | `54:1163` (F) → `54:1164` (V) + `54:1165` (F) → `54:1166` (V) + `54:1167` (F) → `54:1168` (V) + `54:1169` (F) → `54:1170` (V) | `54:1193` (F) → `54:1194` (V) + `54:1195` (F) → `54:1196` (V) + `54:1197` (F) → `54:1198` (V) + `54:1199` (F) → `54:1200` (V) |
| 5 | `54:1179` (F) → `54:1180` (V) + `54:1181` (F) → `54:1182` (V) + `54:1183` (F) → `54:1184` (V) + `54:1185` (F) → `54:1186` (V) | `54:1209` (F) → `54:1210` (V) + `54:1211` (F) → `54:1212` (V) + `54:1213` (F) → `54:1214` (V) + `54:1215` (F) → `54:1216` (V) |
| 6 | `54:1171` (F) → `54:1172` (V) + `54:1173` (F) → `54:1174` (V) + `54:1175` (F) → `54:1176` (V) + `54:1177` (F) → `54:1178` (V) | `54:1201` (F) → `54:1202` (V) + `54:1203` (F) → `54:1204` (V) + `54:1205` (F) → `54:1206` (V) + `54:1207` (F) → `54:1208` (V) |

Total internal: 20 + 12 + 6 + 42 = **80 node** (48 level-2 + 14 level-3 + 12 level-4 + 6 level-5).

## 6. Seluruh Teks (54 node)

| Node ID | Teks | Font | Size | Warna | Posisi | Ukuran |
|---|---|---|---|---|---|---|
| `54:1000` | TQA Darussalam | Poppins SemiBold | 25 | `#ffffff` | (61, 172) | 246×52 |
| `54:1001` | `Admin\nwellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#ffffff` | (110, 247) | 218×79 |
| `54:1006` | Dashboard | Poppins SemiBold | 21 | `#ffffff` | (108, 346) | 246×52 |
| `54:1013` | Kelola User | Poppins SemiBold | 21 | `#ffffff` | (110, 422) | 246×52 |
| `54:1014` | Mata Pelajaran | Poppins SemiBold | 21 | `#ffffff` | (112, 491) | 246×52 |
| `54:1015` | Kelola kelas | Poppins SemiBold | 21 | `#ffffff` | (108, 562) | 246×52 |
| `54:1016` | Kelola Jadwal | Poppins SemiBold | 21 | `#ffffff` | (108, 638) | 246×52 |
| `54:1017` | Laporan | Poppins SemiBold | 21 | `#ffffff` | (108, 704) | 246×52 |
| `54:1018` | Logout | Poppins SemiBold | 21 | `#ffffff` | (110, 773) | 246×52 |
| `54:1030` | Kamis, 15 Oktober  2026 | Poppins SemiBold | 24 | `#182433` | (393, 47) | 297×38 |
| `54:1035` | `Admin\nwellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#182433` | (1152, 26) | 218×79 |
| `54:1040` | `Kelola User\nKelola data santri, guru dan Admin...` | tidak dikembalikan | tidak dikembalikan | `#182433` | (501, 138) | 487×64 |
| `54:1046` | 7 | Poppins Medium | 18 | `#182433` | (935, 913) | 28×23 |
| `54:1048` | ... | Poppins Medium | 18 | `#182433` | (895, 909) | 28×23 |
| `54:1050` | 2 | Poppins Medium | 18 | `#182433` | (853, 914) | 28×23 |
| `54:1052` | 1 | Poppins Medium | 18 | `#647182` | (811, 914) | 28×23 |
| `54:1056` | Cari Admin... | Poppins Medium | 16 | `#647182` | (491, 374) | 181×23 |
| `54:1057` | Semua Kelas | Poppins Medium | 16 | `#647182` | (936, 374) | 181×23 |
| `54:1058` | Semua Status | Poppins Medium | 16 | `#647182` | (1175, 374) | 181×23 |
| `54:1066` | Santri | Poppins SemiBold | 19 | `#465362` | (520, 278) | 94×52 |
| `54:1067` | + Tambah Admin | Poppins SemiBold | 19 | `#ffffff` | (1180, 279) | 176×52 |
| `54:1068` | Guru | Poppins SemiBold | 19 | `#182433` | (759, 279) | 94×52 |
| `54:1069` | Admin | Poppins SemiBold | 19 | `#ffffff` | (973, 278) | 94×52 |
| `54:1087` | NO | Poppins Bold | 17 | `#0c6b53` | (436, 465) | 120×52 |
| `54:1088` | Nama Admin | Poppins Bold | 17 | `#0c6b53` | (485, 465) | 145×52 |
| `54:1089` | Jenis Kelamin | Poppins Bold | 17 | `#0c6b53` | (672, 462) | 149×52 |
| `54:1090` | Email | Poppins Bold | 17 | `#0c6b53` | (867, 460) | 151×52 |
| `54:1092` | Status | Poppins Bold | 17 | `#0c6b53` | (1133, 467) | 145×52 |
| `54:1094` | Aksi | Poppins Bold | 17 | `#0c6b53` | (1262, 465) | 120×52 |
| `54:1101` | 1 | Poppins SemiBold | 15 | `#182433` | (450, 532) | 24×34 |
| `54:1102` | 2 | Poppins SemiBold | 16 | `#182433` | (450, 599) | 24×34 |
| `54:1103` | 3 | Poppins SemiBold | 16 | `#182433` | (450, 664) | 24×34 |
| `54:1104` | 4 | Poppins SemiBold | 16 | `#182433` | (450, 726) | 24×34 |
| `54:1105` | 5 | Poppins SemiBold | 16 | `#182433` | (451, 787) | 24×34 |
| `54:1106` | 6 | Poppins SemiBold | 16 | `#182433` | (450, 851) | 24×34 |
| `54:1140` | Aktif | Poppins SemiBold | 18 | `#096147` | (1142, 534) | 53×29 |
| `54:1141` | Aktif | Poppins SemiBold | 18 | `#096147` | (1142, 596) | 53×29 |
| `54:1142` | Aktif | Poppins SemiBold | 18 | `#096147` | (1137, 723) | 53×29 |
| `54:1143` | Aktif | Poppins SemiBold | 18 | `#096147` | (1142, 785) | 53×29 |
| `54:1144` | Aktif | Poppins SemiBold | 18 | `#096147` | (1142, 848) | 53×29 |
| `54:1145` | Nonaktif | Poppins SemiBold | 18 | `#a51f23` | (1124, 660) | 79×29 |
| `993:150` | Welly Zahra | Poppins SemiBold | 16 | `#182433` | (485, 535) | 246×52 |
| `993:152` | Welly Zahra | Poppins SemiBold | 16 | `#182433` | (485, 599) | 246×52 |
| `993:154` | Welly Zahra | Poppins SemiBold | 16 | `#182433` | (485, 663) | 246×52 |
| `993:156` | Welly Zahra | Poppins SemiBold | 16 | `#182433` | (485, 726) | 246×52 |
| `993:158` | Welly Zahra | Poppins SemiBold | 16 | `#182433` | (485, 786) | 246×52 |
| `993:160` | Welly Zahra | Poppins SemiBold | 16 | `#182433` | (485, 850) | 246×52 |
| `993:162` | Perempuan | Poppins SemiBold | 16 | `#182433` | (691, 535) | 246×52 |
| `993:164` | Perempuan | Poppins SemiBold | 16 | `#182433` | (691, 598) | 246×52 |
| `993:166` | Perempuan | Poppins SemiBold | 16 | `#182433` | (691, 658) | 246×52 |
| `993:168` | Perempuan | Poppins SemiBold | 16 | `#182433` | (689, 723) | 246×52 |
| `993:170` | Perempuan | Poppins SemiBold | 16 | `#182433` | (691, 782) | 246×52 |
| `993:172` | Perempuan | Poppins SemiBold | 16 | `#182433` | (691, 846) | 246×52 |
| `993:174` | wellyzahra@gmail.com | Poppins SemiBold | 16 | `#182433` | (860, 534) | 246×52 |

**Catatan teks:**

- `54:1030`: teks tanggal memuat **dua spasi** antara `Oktober` dan `2026` (`Kamis, 15 Oktober  2026`).
- `54:1015`: `Kelola kelas` memakai huruf kecil, sedangkan menu lain memakai kapital (`Kelola User`, `Kelola Jadwal`).
- `54:1040`: baris kedua `Kelola data santri, guru dan Admin...` memakai `Admin` kapital di tengah kalimat dan diakhiri tiga titik; `fontName`/`fontSize` tidak dikembalikan.
- `54:1001` dan `54:1035`: konten identik (`Admin\nwellyzahra@gmail.com`), keduanya tanpa `fontSize`.
- `54:1145`: satu-satunya teks status `Nonaktif`; baris lain bertuliskan `Aktif`.
- `993:174`: satu-satunya node teks email yang ada; tidak ada node teks email untuk baris 2–6.
- Semua 54 node teks: `textAutoResize: NONE`, `textTruncation: DISABLED`, `lineHeight: AUTO`, `letterSpacing: 0%`; `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan.
- Pengulangan nama `Welly Zahra` dan jenis kelamin `Perempuan` pada enam baris serta minimnya node email dapat merupakan data dummy/placeholder; status tersebut belum dapat dipastikan dari metadata.

---

## 7. Ukuran dan Posisi Elemen Penting

Koordinat relatif terhadap root `Desktop - 7` (`54:995`).

### 7.1 Sidebar

| Node ID | Elemen | Posisi | Ukuran | Batas / catatan |
|---|---|---|---|---|
| `54:996` | Latar sidebar | (-22, -20) | 380×1110 | Kanan 358, bawah 1090; keluar root kiri 22, atas 20, bawah 66 |
| `54:997` | Ikon user sidebar | (28, 249) | 61×55 | Kanan 89, bawah 304 |
| `54:998` | Frame logo | (149, 99) | 69×69 | Kanan 218, bawah 168; pusat (183.5, 133.5) |
| `54:1004` | image 6 | (135, 92) | 98×63 | Kanan 233, bawah 155; beririsan dengan area `54:998` (irisan x 149–218, y 99–155) |
| `54:1000` | TQA Darussalam | (61, 172) | 246×52 | Kanan 307, bawah 224; pusat x 184; bawah 4 px di bawah logo |
| `54:1001` | Akun sidebar | (110, 247) | 218×79 | Kanan 328, bawah 326 |
| `54:1002` | Hamburger | (20, 26) | 54×54 | Kanan 74, bawah 80 |
| `54:1072` | Frame tanpa child | (26, 31) | 47×38 | Kanan 73, bawah 69; berada dalam area kotak hamburger `54:1002`; 0 child |
| `54:1005` | Highlight menu aktif | (-9, 401) | 345×71 | Kanan 336, bawah 472; keluar root kiri 9 |
| `54:1007` | Ikon Dashboard | (34, 339) | 46×46 | Kanan 80, bawah 385; pusat (57, 362) |
| `54:1006` | Teks Dashboard | (108, 346) | 246×52 | Kanan 354, bawah 398; pusat y 372 |
| `54:1012` | Ikon Kelola User (vector bebas) | (37, 417) | 46×35 | Kanan 83, bawah 452; pusat (60, 434.5) |
| `54:1013` | Teks Kelola User | (110, 422) | 246×52 | Kanan 356, bawah 474; pusat y 448; melewati highlight (kanan 336) 20 px dan bawah highlight (472) 2 px |
| `54:1019` | Ikon Mata Pelajaran | (39, 483) | 41×41 | Kanan 80, bawah 524; pusat (59.5, 503.5) |
| `54:1014` | Teks Mata Pelajaran | (112, 491) | 246×52 | Kanan 358, bawah 543; pusat y 517; kanan tepat di tepi kanan sidebar |
| `54:1021` | Ikon Kelola kelas | (42, 558) | 36×36 | Kanan 78, bawah 594; pusat (60, 576) |
| `54:1015` | Teks Kelola kelas | (108, 562) | 246×52 | Kanan 354, bawah 614; pusat y 588 |
| `54:1023` | Ikon Kelola Jadwal | (43, 635) | 36×36 | Kanan 79, bawah 671; pusat (61, 653) |
| `54:1016` | Teks Kelola Jadwal | (108, 638) | 246×52 | Kanan 354, bawah 690; pusat y 664 |
| `54:1025` | Ikon Laporan | (51, 706) | 29×29 | Kanan 80, bawah 735; pusat (65.5, 720.5) |
| `54:1017` | Teks Laporan | (108, 704) | 246×52 | Kanan 354, bawah 756; pusat y 730 |
| `54:1027` | Ikon Logout | (43, 771) | 37×37 | Kanan 80, bawah 808; pusat (61.5, 789.5) |
| `54:1018` | Teks Logout | (110, 773) | 246×52 | Kanan 356, bawah 825; pusat y 799 |

### 7.2 Topbar

| Node ID | Elemen | Posisi | Ukuran | Batas / catatan |
|---|---|---|---|---|
| `54:1030` | Tanggal | (393, 47) | 297×38 | Kanan 690, bawah 85; pusat y 66 |
| `54:1031` | Lonceng | (1010, 38) | 40×40 | Kanan 1050, bawah 78; pusat (1030, 58) |
| `54:1038` | Ikon user topbar | (1084, 33) | 49×48 | Kanan 1133, bawah 81; pusat (1108.5, 57) |
| `54:1035` | Akun topbar | (1152, 26) | 218×79 | Kanan 1370, bawah 105; pusat y 65.5 |
| `54:1036` | Frame panah profil | (1425, 48) | 23×46 | Kanan 1448 > root 1440 (**keluar 8 px**); bawah 94; pusat y 71 |
| `54:1039` | Garis topbar | (358, 115) | 1082×2 | Kanan 1440, bawah 117; mulai di tepi kanan sidebar |

### 7.3 Heading, Tab, Tombol, Filter

| Node ID | Elemen | Posisi | Ukuran | Batas / catatan |
|---|---|---|---|---|
| `54:1059` | Ikon halaman | (388, 125) | 99×99 | Kanan 487, bawah 224; pusat (437.5, 174.5) |
| `54:1040` | Judul + subjudul | (501, 138) | 487×64 | Kanan 988, bawah 202; pusat y 170; jarak kiri dari ikon 14 px |
| `54:1062` | Tab Santri | (416, 265) | 228×57 | Kanan 644, bawah 322; pusat x 530 |
| `54:1070` | Ikon tab Santri | (470, 275) | 33×33 | Kanan 503; pusat (486.5, 291.5) |
| `54:1066` | Teks Santri | (520, 278) | 94×52 | Kanan 614; gabungan ikon+teks 470–614, pusat 542 (**+12** dari pusat tab) |
| `54:1065` | Tab Guru | (644, 265) | 228×57 | Kanan 872; pusat x 758 |
| `54:1073` | Ikon Guru (vector bebas) | (708, 281) | 32×27 | Kanan 740; pusat (724, 294.5) |
| `54:1068` | Teks Guru | (759, 279) | 94×52 | Kanan 853; gabungan ikon+teks 708–853, pusat 780.5 (**+22.5** dari pusat tab) |
| `54:1064` | Tab Admin (aktif) | (872, 265) | 228×57 | Kanan 1100; pusat x 986 |
| `54:1074` | Ikon tab Admin | (928, 275) | 33×33 | Kanan 961; pusat (944.5, 291.5) |
| `54:1069` | Teks Admin | (973, 278) | 94×52 | Kanan 1067; gabungan ikon+teks 928–1067, pusat 997.5 (**+11.5** dari pusat tab) |
| `54:1063` | Tombol + Tambah Admin | (1142, 265) | 228×57 | Kanan 1370; pusat x 1256; gap 42 px dari tab Admin; 9 px sebelum tepi kanan kartu (1379) |
| `54:1067` | Teks + Tambah Admin | (1180, 279) | 176×52 | Kanan 1356; pusat x 1268 (**+12** dari pusat tombol) |
| `54:1053` | Search box | (416, 360) | 471×51 | Kanan 887, bawah 411 |
| `54:1079` | Frame ikon search | (429, 365) | 41×41 | Kanan 470, bawah 406; inset kiri 13, atas 5; pusat y 385.5 |
| `54:1056` | Placeholder Cari Admin... | (491, 374) | 181×23 | Kanan 672, bawah 397; inset kiri 75; pusat y 385.5 |
| `54:1054` | Select Semua Kelas | (907, 360) | 226×51 | Kanan 1133, bawah 411; gap 20 px dari search |
| `54:1057` | Teks Semua Kelas | (936, 374) | 181×23 | Kanan 1117, bawah 397; inset kiri 29 |
| `54:1081` | Frame panah select kelas | (1117, 374) | 23×46 | Kanan 1140 > box 1133 (**keluar kanan 7 px**); bawah 420 > box 411 (**keluar bawah 9 px**) |
| `54:1055` | Select Semua Status | (1153, 360) | 226×51 | Kanan 1379, bawah 411; gap 20 px dari select kelas |
| `54:1058` | Teks Semua Status | (1175, 374) | 181×23 | Kanan 1356, bawah 397; inset kiri 22 |
| `54:1083` | Frame panah select status | (1359, 374) | 23×46 | Kanan 1382 > box 1379 (**keluar kanan 3 px**); bawah 420 > box 411 (**keluar bawah 9 px**) |

### 7.4 Kartu, Header Tabel, dan Garis

| Node ID | Elemen | Posisi | Ukuran | Batas / catatan |
|---|---|---|---|---|
| `54:1041` | Kartu tabel | (416, 437) | 963×525 | Kanan 1379, bawah 962; margin kanan root 61, bawah root 62; radius 10; DROP_SHADOW `#61b55c80` r4 (0,4) opacity 0.5 |
| `54:1085` | Header strip | (416, 437) | 963×77 | Kanan 1379, bawah 514; radius 10; `#f1f7f5` |
| `54:1086` | Strip penutup header | (416, 493) | 963×21 | Kanan 1379, bawah 514; tanpa radius; `#f1f7f5`; menumpuk 21 px bagian bawah header strip |
| `54:1087` | Header NO | (436, 465) | 120×52 | Kanan 556, bawah 517 (3 px lewat strip 514) |
| `54:1088` | Header Nama Admin | (485, 465) | 145×52 | Kanan 630, bawah 517 (3 px lewat strip) |
| `54:1089` | Header Jenis Kelamin | (672, 462) | 149×52 | Kanan 821, bawah 514 |
| `54:1090` | Header Email | (867, 460) | 151×52 | Kanan 1018, bawah 512 |
| `54:1092` | Header Status | (1133, 467) | 145×52 | Kanan 1278, bawah 519 (5 px lewat strip) |
| `54:1094` | Header Aksi | (1262, 465) | 120×52 | Kanan 1382 > kartu 1379 (**keluar kanan 3 px**); bawah 517 |
| `54:1095` | Divider baris 1 | (421, 578) | 953×2 | Kanan 1374 (inset 5 kiri/kanan kartu); radius 5 |
| `54:1096` | Divider baris 2 | (421, 641) | 953×2 | Jarak 63 px dari divider sebelumnya |
| `54:1097` | Divider baris 3 | (421, 704) | 953×2 | Jarak 63 |
| `54:1098` | Divider baris 4 | (421, 767) | 953×2 | Jarak 63 |
| `54:1099` | Divider baris 5 | (421, 830) | 953×2 | Jarak 63 |
| `54:1100` | Divider baris 6 | (421, 893) | 953×2 | Jarak 63 |

Rentang y header teks: `54:1090` 460, `54:1089` 462, `54:1087`/`54:1088`/`54:1094` 465, `54:1092` 467 → **rentang 7 px**.

### 7.5 Baris Data — Posisi per Baris

| Baris | Rentang divider | Nomor (posisi; ukuran) | Nama | Jenis Kelamin | Email | Status bg / teks | Edit bg / ikon | Hapus bg / ikon |
|---|---|---|---|---|---|---|---|---|
| 1 | 514–578 | `54:1101` (450, 532); 24×34 | `993:150` (485, 535) | `993:162` (691, 535) | `993:174` (860, 534) | `54:1138` (1106, 525) 115×42 / `54:1140` (1142, 534) 53×29 | `54:1146` (1234, 523) 55×44 / `54:1159` (1245, 528) 34×34 | `54:1153` (1300, 525) 55×44 / `54:1189` (1313, 530) 33×33 |
| 2 | 578–641 | `54:1102` (450, 599); 24×34 | `993:152` (485, 599) | `993:164` (691, 598) | — | `54:1134` (1106, 589) 115×42 / `54:1141` (1142, 596) 53×29 | `54:1147` + `54:1148` (1234, 587) / `54:1161` (1245, 593) 34×34 | `54:1154` (1302, 587) 55×44 / `54:1191` (1313, 592) 33×33 |
| 3 | 641–704 | `54:1103` (450, 664); 24×34 | `993:154` (485, 663) | `993:166` (691, 658) | — | `54:1139` (1106, 653) 115×42 (`#fee2e2`) / `54:1145` (1124, 660) 79×29 | `54:1152` (1234, 650) / `54:1187` (1244, 653) 34×34 | `54:1155` (1302, 650) / `54:1217` (1313, 656) 33×33 |
| 4 | 704–767 | `54:1104` (450, 726); 24×34 | `993:156` (485, 726) | `993:168` (689, 723) | — | `54:1135` (1106, 715) / `54:1142` (1137, 723) 53×29 | `54:1151` (1234, 715) / `54:1163` (1245, 720) 34×34 (4 lapis) | `54:1158` (1305, 713) / `54:1193` (1316, 719) 33×33 (4 lapis) |
| 5 | 767–830 | `54:1105` (451, 787); 24×34 | `993:158` (485, 786) | `993:170` (691, 782) | — | `54:1136` (1106, 779) / `54:1143` (1142, 785) 53×29 | `54:1149` (1234, 783) / `54:1179` (1245, 787) 34×34 (4 lapis) | `54:1157` (1305, 777) / `54:1209` (1316, 783) 33×33 (4 lapis) |
| 6 | 830–893 | `54:1106` (450, 851); 24×34 | `993:160` (485, 850) | `993:172` (691, 846) | — | `54:1137` (1106, 840) / `54:1144` (1142, 848) 53×29 | `54:1150` (1234, 841) / `54:1171` (1244, 846) 34×34 (4 lapis) | `54:1156` (1305, 840) / `54:1201` (1316, 845) 33×33 (4 lapis) |

Ukuran baku sel/aksi: teks nomor 24×34; nama/jenis kelamin/email 246×52; badge status bg 115×42; teks status 53×29 (Nonaktif 79×29); tombol edit/hapus 55×44; frame ikon edit 34×34; frame ikon hapus 33×33; semua teks nama/jenis/email Poppins SemiBold 16 `#182433`.

### 7.6 Pagination

| Node ID | Elemen | Posisi | Ukuran | Batas / catatan |
|---|---|---|---|---|
| `54:1219` | Kotak prev | (765, 909) | 35×33 | Kanan 800, bawah 942; pusat (782.5, 925.5) |
| `54:1220` | Frame panah prev | (790, 944) | 18×36 | Kanan 808, bawah 980; **di bawah kotak prev 909–942** dan turun 18 px lewat bawah kartu 962 |
| `54:1051` | Kotak angka "1" | (807, 909) | 35×33 | Kanan 842; gap 7 dari prev |
| `54:1052` | Teks "1" | (811, 914) | 28×23 | +4 x, +5 y dari kotak |
| `54:1049` | Kotak angka "2" | (849, 909) | 35×33 | Kanan 884; gap 7 |
| `54:1050` | Teks "2" | (853, 914) | 28×23 | +4 x, +5 y |
| `54:1047` | Kotak "..." | (891, 909) | 35×33 | Kanan 926; gap 7 |
| `54:1048` | Teks "..." | (895, 909) | 28×23 | +4 x, **0 y** |
| `54:1045` | Kotak angka "7" | (933, 909) | 35×33 | Kanan 968; gap 7 |
| `54:1046` | Teks "7" | (935, 913) | 28×23 | **+2 x**, +4 y |
| `54:1042` | Kotak next | (975, 909) | 35×33 | Kanan 1010, bawah 942; pusat (992.5, 925.5); gap 7 dari kotak "7" |
| `54:1043` | Frame panah next | (985, 908) | 18×36 | Kanan 1003, bawah 944; 1 px di atas dan 2 px di bawah kotak next |

Blok pagination: x 765–1010 (lebar 245), pusat x **887.5** vs pusat kartu **897.5** (**−10 px**); y 908–980 (kotak utama 909–942, panah prev sampai 980).

### 7.7 Ringkasan Offset

- Sidebar: posisi x teks menu 108/110/112/108/108/108/110; jarak vertikal antar teks 76/69/71/76/66/69 px; pusat x ikon 57/60/59.5/60/61/65.5/61.5; pusat y teks menu − pusat y ikon = +10/+13.5/+13.5/+12/+11/+9.5/+9.5 px.
- Topbar: pusat y tanggal 66, lonceng 58, ikon user 57, akun 65.5, panah 71 → rentang 14 px.
- Jarak vertikal utama: heading (bawah 224) → tab (265) = 41 px; tab (bawah 322) → filter (360) = 38 px; filter (bawah 411) → kartu (437) = 26 px.
- Kartu: 416..1379 × 437..962; divider 421..1374 (inset 5 px kiri/kanan).
- Tombol hapus bg x: 1300 / 1302 / 1302 / 1305 / 1305 / 1305 (edit bg konstan x 1234).
- Pusat horizontal tombol hapus bg vs ikon: baris 1 bg 1327.5 vs ikon 1329.5 (+2); baris 4 bg 1332.5 vs ikon 1332.5 (0); baris 2–3 dan 5–6 selisih 0.
- Text box nama/jenis/email (tinggi 52) melewati koordinat divider berikutnya: baris 1 nama/gender/email bottom 587/587/586 vs divider 578 (+9/+9/+8); baris 2 651/650 vs 641 (+10/+9); baris 3 nama 715/gender 710 vs 704 (+11/+6); baris 4 nama 778/gender 775 vs 767 (+11/+8); baris 5 nama 838/gender 834 vs 830 (+8/+4); baris 6 nama 902/gender 898 vs 893 (+9/+5).

---

## 8. Hubungan dan Alignment Antarkomponen

- **Struktur datar**: seluruh 134 child langsung berada di bawah root tanpa wrapper/container per section; posisi antar elemen bergantung pada koordinat absolut dan tidak ada `layoutMode` auto-layout yang dikembalikan.
- **Sidebar**:
  - Latar `54:996` menutup x -22..358 dan y -20..1090, keluar root kiri 22 px, atas 20 px, bawah 66 px; root `clipsContent: true`.
  - Logo: frame `54:998` 149..218 × 99..168 dan image `54:1004` 135..233 × 92..155 beririsan (irisan x 149–218, y 99–155); frame logo dan image tidak sejajar kiri/kanan (selisih kiri 14 px, kanan 15 px, atas 7 px, bawah 13 px). Judul `54:1000` 61..307 × 172..224 berpusat x 184 (≈ pusat logo 183.5/184 image), 4 px di bawah frame logo dan 17 px di bawah image.
  - Akun: instance user `54:997` 28..89 × 249..304; teks `54:1001` 110..328 × 247..326; gap horizontal 21 px; tinggi teks 79 vs ikon 55.
  - Hamburger `54:1002` 20..74 × 26..80; frame tanpa child `54:1072` 26..73 × 31..69 sepenuhnya berada dalam area hamburger.
  - Highlight aktif `54:1005` x -9..336, y 401..472; ikon `54:1012` 37..83 × 417..452; teks `54:1013` 110..356 × 422..474. Teks melewati sisi kanan highlight 20 px dan bawah highlight 2 px; highlight keluar root 9 px di kiri.
  - Gap ikon→teks menu: Dashboard 28 px (80→108); Kelola User 27 (83→110); Mata Pelajaran 32 (80→112); Kelola kelas 30 (78→108); Kelola Jadwal 29 (79→108); Laporan 28 (80→108); Logout 30 (80→110).
  - Tepi kanan text box menu: 354/356/358/354/354/354/356; text box Mata Pelajaran menyentuh tepi kanan sidebar 358.
  - Pusat y teks menu berada 9.5–13.5 px di bawah pusat y ikon pasangannya.
- **Topbar**:
  - Tanggal 393..690; lonceng 1010..1050 (gap 320); ikon user 1084..1133 (gap 34); akun 1152..1370 (gap 19); panah 1425..1448 (gap 55, lalu keluar root 8 px).
  - Pusat y elemen topbar 57–71 (rentang 14 px).
  - Garis `54:1039` x 358..1440 sejajar tepi kanan sidebar (358) dan tepi kanan root (1440).
- **Heading**:
  - Ikon halaman 388..487 × 125..224; judul `54:1040` 501..988 × 138..202; gap kiri 14 px; pusat y ikon 174.5 vs teks 170 (teks 4.5 px lebih atas).
- **Tab dan tombol**:
  - Tiga tab bersambung tanpa gap: 416–644, 644–872, 872–1100; tombol `+ Tambah Admin` 1142–1370 (gap 42 px; berakhir 9 px sebelum tepi kanan kartu 1379).
  - Konten tab terhadap pusat masing-masing: Santri +12 px, Guru +22.5 px, Admin +11.5 px; teks tombol +12 px dari pusat tombol. Apakah tampak tidak terpusat secara optis belum diverifikasi karena alignment teks tidak dikembalikan.
- **Filter**:
  - Search 416..887 (471×51); select kelas 907..1133 (226×51, gap 20); select status 1153..1379 (226×51, gap 20; tepi kanan sejajar kartu 1379).
  - Search: ikon inset kiri 13, atas 5; placeholder inset kiri 75; keduanya pusat y 385.5 (sejajar pusat vertikal box 385.5).
  - Select kelas: teks inset kiri 29; panah frame `54:1081` inset kiri 210 dari box, tetapi melewati kanan box 7 px dan bawah box 9 px.
  - Select status: teks inset kiri 22; panah frame `54:1083` inset kiri 206, melewati kanan box 3 px dan bawah box 9 px.
- **Kartu dan tabel**:
  - Kartu 416..1379 × 437..962; header strip `54:1085` 416..1379 × 437..514 ditumpuk strip `54:1086` 416..1379 × 493..514 (area 493–514 dua lapis).
  - Garis divider `54:1095`–`54:1100` seragam x 421..1374, tinggi 2, jarak 63 px, inset 5 px dari tepi kartu.
  - Header kolom: y 460/462/465/465/465/467 (tidak sejajar); bottom text box 512–519 terhadap bottom header strip 514 (NO/Nama Admin/Aksi +3, Status +5, Email −2, Jenis Kelamin 0); Aksi melewati tepi kanan kartu 3 px.
  - Perbandingan koordinat kiri text box header vs konten (bukan posisi glyph aktual): NO 436 vs nomor 450/451; Nama Admin 485 vs nama 485; Jenis Kelamin 672 vs jenis kelamin 691 (baris 4: 689); Email 867 vs email 860; Status 1133 vs bg status 1106 dan teks status 1142 (baris 4: 1137); Aksi 1262 vs tombol edit bg 1234/ikon edit 1245 (1244 baris 3/6) dan tombol hapus bg 1300–1305/ikon hapus 1313/1316.
  - Status: pusat horizontal teks Aktif x 1168.5 vs pusat bg 1163.5 (+5) pada baris 1,2,5,6; baris 4 teks x 1137 (pusat 1163.5) = 0; Nonaktif x 1124 (pusat 1163.5) = 0. Selisih pusat vertikal teks vs bg: baris 1 +2.5; baris 2 +0.5; baris 3 +0.5; baris 4 +1.5; baris 5 −0.5; baris 6 +1.5 px.
  - Tombol edit: bg x 1234 (seragam, lebar 55); ikon x 1245 (baris 3 & 6: 1244); pusat x ikon 1262 vs bg 1261.5 (selisih ±0.5); pusat y ikon vs bg: 0/+1/−2/0/−1/0 px.
  - Tombol hapus: bg x 1300/1302/1302/1305/1305/1305; ikon x 1313 (baris 1–3) / 1316 (baris 4–6); pusat x ikon vs bg: baris 1 +2, baris 2–6 0; pusat y ikon vs bg: −0.5/−0.5/+0.5/+0.5/+0.5/−0.5 px.
  - Ikon aksi baris 4–6: frame `fe:edit`/`fluent:delete-32-filled` bersarang 4 lapis dengan satu vector identik di tiap lapis; baris 1–3 hanya 1 frame + 1 vector.
- **Pagination**:
  - Deretan 6 kotak 35×33 di x 765, 807, 849, 891, 933, 975 (jarak 7 px); pusat blok 887.5 vs pusat kartu 897.5 (−10 px).
  - Teks di dalam kotak: offset x +4 untuk "1"/"2"/"...", +2 untuk "7"; offset y +5 untuk "1"/"2", 0 untuk "...", +4 untuk "7".
  - Panah prev frame `54:1220` (790, 944) 18×36 berada seluruhnya di bawah kotak prev (909–942), turun sampai y 980 (18 px lewat bawah kartu 962).
  - Panah next frame `54:1043` (985, 908) 18×36 dimulai 1 px di atas kotak next (909) dan berakhir 2 px di bawah kotak (942), dengan inset kiri 10 px dan kanan 7 px di dalam kotak 975–1010.
  - Border: prev/next `#647182`; kotak angka `#000000`; semua kotak radius 2.

---

## 9. Temuan Masalah dan Ketidakkonsistenan

### 9.1 Temuan Terkonfirmasi dari Metadata (24)

1. **Node email hanya ada untuk baris 1**: `993:174` (`wellyzahra@gmail.com`) di (860, 534); tidak ada node teks email untuk baris 2–6. Apakah karena data dummy atau kekurangan desain belum dapat dipastikan.
2. **Latar tombol edit duplikat**: `54:1148` identik dengan `54:1147` di (1234, 587) 55×44 `#fef3c7` stroke `#fef3c7` radius 5.
3. **Frame ikon aksi baris 4–6 bersarang empat lapis dengan satu vector identik di dalam tiap lapis**: rantai edit `54:1163→1165→1167→1169` (vector `54:1164`/`1166`/`1168`/`1170`), `54:1179→1181→1183→1185`, `54:1171→1173→1175→1177`; rantai hapus `54:1193→1195→1197→1199` (vector `54:1194`/`1196`/`1198`/`1200`), `54:1209→1211→1213→1215`, `54:1201→1203→1205→1207`. Baris 1–3 hanya 1 frame + 1 vector.
4. **Latar tombol hapus bergeser ke kanan**: x 1300 (baris 1), 1302 (baris 2–3), 1305 (baris 4–6); latar edit tetap x 1234 di semua baris.
5. **Ikon aksi bergeser antar baris**: ikon hapus x 1313 (baris 1–3) vs 1316 (baris 4–6); ikon edit x 1244 (baris 3 & 6) vs 1245 (baris lain).
6. **Frame panah prev berada di luar kotak prev**: `54:1220` di (790, 944) 18×36, sedangkan kotak prev `54:1219` di (765, 909) 35×33 (765–800 × 909–942); frame turun sampai y 980, 38 px di bawah kotak prev dan 18 px di bawah kartu (962).
7. **Frame panah next tidak pas di dalam kotak next**: `54:1043` di (985, 908) 18×36 vs kotak `54:1042` di (975, 909) 35×33 (975–1010 × 909–942); 1 px di atas kotak, 2 px di bawah kotak, inset kiri 10 px dan kanan 7 px.
8. **Blok pagination tidak terpusat secara horizontal**: pusat blok x 887.5 vs pusat kartu x 897.5 → selisih −10 px.
9. **Label pagination tidak sejajar dan warna "1" berbeda**: teks "..." `54:1048` y 909 vs "1"/"2" y 914 dan "7" `54:1046` y 913; offset x "7" +2 vs lainnya +4; teks "1" `54:1052` `#647182` sedangkan "2"/"..."/"7" `#182433`.
10. **Border kotak pagination tidak seragam**: prev/next stroke `#647182`, kotak angka stroke `#000000`; seluruhnya radius 2.
11. **Beberapa vector melewati batas frame dan beberapa frame keluar batas root/kotak**:
    - Vector `54:1037` (lokal (18.37, 35.44) 13.67×24.86) melewati frame `54:1036` 23×46 (sisi kanan lokal 32.04 > 23; bawah lokal 60.30 > 46); frame `54:1036` sendiri di x 1425 + 23 = 1448, keluar root 1440 sebesar 8 px.
    - Vector `54:1082` dan `54:1084` memakai geometri lokal yang sama dalam frame panah 23×46 (`54:1081`, `54:1083`); frame `54:1081` keluar kanan box select kelas 7 px dan bawah 9 px; frame `54:1083` keluar kanan 3 px dan bawah 9 px.
    - Vector `54:1044` dan `54:1221` (lokal (14.38, 27.74) 10.7×19.45) melewati frame 18×36 (kanan lokal 25.08 > 18; bawah lokal 47.19 > 36).
12. **Header kolom tabel tidak sejajar vertikal dan beberapa keluar dari header strip**: top y 460–467 (rentang 7 px); text box NO/Nama Admin/Aksi berakhir y 517 dan Status y 519, melewati bawah header strip 514 (3–5 px); text box Email berakhir 512; text box Aksi berakhir x 1382, melewati tepi kanan kartu 1379 sebesar 3 px.
13. **Koordinat header kolom vs konten tidak seragam** (perbandingan text box, bukan glyph): Email header x 867 vs teks email x 860 (+7); Status header x 1133 vs bg status x 1106 / teks status x 1142 (baris 4: 1137); Aksi header x 1262 vs bg edit x 1234, ikon edit x 1244/1245, bg hapus x 1300–1305, ikon hapus x 1313/1316; NO header x 436 vs nomor x 450/451; Jenis Kelamin header x 672 vs data x 691 (baris 4: 689); Nama Admin header x 485 sama dengan data x 485.
14. **Text box sel (tinggi 52) melewati koordinat divider baris berikutnya**: nama/jenis kelamin/email baris 1 bottom 587/587/586 vs divider 578 (+9/+9/+8); baris 2 651/650 vs 641 (+10/+9); baris 3 nama 715/gender 710 vs 704 (+11/+6); baris 4 nama 778/gender 775 vs 767 (+11/+8); baris 5 nama 838/gender 834 vs 830 (+8/+4); baris 6 nama 902/gender 898 vs 893 (+9/+5).
15. **Posisi teks status tidak konsisten**: teks "Aktif" baris 4 `54:1142` x 1137 vs baris lain x 1142 (selisih 5 px); "Nonaktif" `54:1145` x 1124; pusat horizontal teks vs bg +5 px pada baris 1/2/5/6 dan 0 pada baris 4/3 (Nonaktif); selisih pusat vertikal teks vs bg −0.5 s.d. +2.5 px.
16. **Posisi teks jenis kelamin baris 4 berbeda**: `993:168` x 689 vs 691 pada baris lain (−2 px).
17. **Nomor baris tidak seragam**: `54:1101` (baris 1) memakai fontSize 15 vs 16 pada baris lain; `54:1105` (baris 5) x 451 vs 450.
18. **Sidebar tidak konsisten**:
    - Ukuran ikon menu bervariasi: 46×46 (`54:1007`), 46×35 (`54:1012`), 41×41 (`54:1019`), 36×36 (`54:1021`), 36×36 (`54:1023`), 29×29 (`54:1025`), 37×37 (`54:1027`).
    - Posisi x teks menu 108/110/112; jarak vertikal antar teks 76/69/71/76/66/69 px; pusat x ikon 57–65.5; pusat y teks 9.5–13.5 px di bawah pusat y ikon.
    - Ikon Kelola User `54:1012` dan ikon tab Guru `54:1073` berupa VECTOR bebas tanpa frame, berbeda dari ikon lain yang dibungkus FRAME.
    - Logo frame `54:998` dan image `54:1004` beririsan; highlight `54:1005` keluar root kiri 9 px; text box Kelola User melewati highlight (kanan +20, bawah +2 px).
19. **Frame `54:1072` tanpa child**: `fa-solid:chalkboard-teacher`, (26, 31) 47×38, 0 child, berada di dalam area hamburger `54:1002` (20–74 × 26–80); perilaku render-nya belum diverifikasi secara visual.
20. **Kontras hasil perhitungan metadata (bukan bukti final keterbacaan render)**: teks `#ffffff` di atas highlight `#2dd4c0` ≈ **1.86:1**; ikon edit `#fbbc05` di atas `#fef3c7` ≈ **1.53:1**. Sebagai pembanding terhitung: status Aktif `#096147` di `#e6f8ec` ≈ 6.7:1; Nonaktif `#a51f23` di `#fee2e2` ≈ 6.1:1; placeholder `#647182` di `#ffffff` ≈ 4.97:1; header `#0c6b53` di `#f1f7f5` ≈ 5.97:1. Semua angka perlu diverifikasi pada render aktual.
21. **Radius tidak seragam**: input filter & kartu radius 10; tab/tombol/status bg radius 7; sidebar/highlight/tombol edit/hapus radius 5; pagination radius 2; divider radius 5 pada tinggi 2 px; frame ikon radius 0. Apakah perbedaan ini disengaja belum terverifikasi.
22. **Metadata tipografi tidak lengkap**: `fontSize` tidak dikembalikan untuk `54:1001`, `54:1035`, `54:1040`; `fontName` juga tidak dikembalikan untuk `54:1040`. Ukuran teks yang terbaca bervariasi 15/16/17/18/19/21/24/25. Semua teks `lineHeight: AUTO`, `letterSpacing: 0%`, `textAutoResize: NONE`, `textTruncation: DISABLED`; alignment tidak dikembalikan.
23. **Ketidakkonsistenan copy dan data (sebagian dapat berupa data dummy)**:
    - `54:1030` memuat dua spasi antara `Oktober` dan `2026`.
    - `54:1015` "Kelola kelas" huruf kecil vs menu lain kapital.
    - `54:1040` memakai "Admin..." kapital di tengah kalimat dan elipsis tiga titik.
    - Enam baris menampilkan nama `Welly Zahra` dan jenis kelamin `Perempuan` yang sama; data ini dapat merupakan placeholder/dummy.
    - Hanya satu node email; status 5 Aktif dan 1 Nonaktif; apakah variasi ini representasi data dummy belum dapat dipastikan.
24. **Struktur dan layer**: 134 child langsung di root tanpa container/auto-layout; sidebar `54:996` keluar batas root kiri/atas/bawah; 51 node memiliki fill `#ffffff` dengan `visible: false`; header tabel terdiri atas dua lapis (`54:1085` 963×77 radius 10 + `54:1086` 963×21 tanpa radius); satu-satunya `DROP_SHADOW` ada pada kartu `54:1041` (`#61b55c80`, radius 4, offset (0,4), opacity 0.5).

### 9.2 Potensi Masalah Visual yang Belum Diverifikasi (13)

1. **Potensi tabrakan/overflow glyph**: text box header melewati strip header (hingga +5 px), text box sel melewati koordinat divider berikutnya hingga 11 px, dan text box Aksi melewati tepi kanan kartu 3 px; perlu render visual karena posisi glyph dan alignment sebenarnya tidak tersedia.
2. **Potensi tampilan panah terpotong**: beberapa vector melewati batas frame 18×36/23×46 dan frame memiliki `clipsContent: true`, sementara frame panah topbar/select keluar dari root atau kotak; apakah panah tampak terpotong/tergeser perlu dicek pada render.
3. **Penempatan panah pagination**: panah prev berada di bawah kotak prev dan panah next melewati atas/bawah kotak next; apakah tampak terlepas/tidak sejajar dengan kotak angka belum diverifikasi.
4. **Penampakan ikon aksi baris 4–6**: empat lapis frame dengan vector identik di dalamnya berpotensi tampak lebih tebal/pekat dibanding baris 1–3; perlu vizualisasi render.
5. **Duplikasi latar edit baris 2**: `54:1147` dan `54:1148` menempati posisi identik; apakah menimbulkan perbedaan tampilan/stacking perlu verifikasi visual.
6. **Keterbacaan aktual**: nilai kontras `#ffffff` di `#2dd4c0` (±1.86:1) dan `#fbbc05` di `#fef3c7` (±1.53:1) adalah hasil hitung metadata, bukan bukti final keterbacaan pada render (termasuk ketebalan stroke/font rendering).
7. **Shadow hijau kartu**: `DROP_SHADOW #61b55c80` radius 4, offset (0,4), opacity 0.5 — apakah bayangan tampak hijau/berbeda dari shadow netral perlu dilihat pada render.
8. **Komposisi logo**: `image 6` `54:1004` (fill IMAGE) beririsan dengan frame logo `54:998`; isi dan tampilan akhir komposisi belum dapat diverifikasi.
9. **Frame `54:1072` tanpa child**: bertumpuk di area hamburger; metadata menunjukkan 0 child tetapi apakah frame tampak/tidak tampak atau memengaruhi clipping render belum dapat disimpulkan tanpa pemeriksaan visual.
10. **Pusat optis tab/tombol**: konten tab dan tombol bergeser +11.5 s.d. +22.5 px dari pusat kotak; apakah terlihat tidak center secara visual belum terverifikasi.
11. **Kesejajaran vertikal topbar**: pusat y elemen bervariasi 57–71 px (rentang 14 px); apakah tampak tidak sejajar perlu dilakukan pemeriksaan render.
12. **Kesejajaran ikon dan teks sidebar**: pusat y teks 9.5–13.5 px di bawah pusat ikon, ukuran ikon 29–46 px, dan jarak vertikal menu 66–76 px; apakah terlihat tidak konsisten belum diverifikasi.
13. **Perilaku teks panjang dan penanda "1" pagination**: semua teks `textAutoResize: NONE`; teks nama/email/status yang lebih panjang berpotensi terpotong/meluber atau menabrak kolom sebelah (text box email berakhir di x 1106, tepat di tepi kiri bg status 1106). Warna "1" `#647182` yang berbeda dari angka lain juga belum dapat dipastikan apakah menandakan halaman aktif atau warna yang keliru.

---

## 10. Informasi yang Belum Dapat Diverifikasi / Gagal Diperoleh

- **Render visual belum diverifikasi**: tidak ada screenshot/export yang diambil; posisi glyph aktual, pemotongan (clipping) oleh frame/root, penampakan panah, ketebalan efek empat lapis, shadow hijau kartu, dan komposisi logo belum dapat dipastikan dari metadata saja.
- **Properti alignment teks**: `textAlignHorizontal` dan `textAlignVertical` tidak dikembalikan untuk 54 node teks.
- **Metadata font tidak lengkap**: `fontName` dan `fontSize` untuk `54:1040`; `fontSize` untuk `54:1001` dan `54:1035` tidak dikembalikan.
- **Isi gambar**: `54:1004` (`image 6`) hanya mengembalikan fill bertipe `IMAGE`; isi/hash/preview tidak tersedia.
- **Sumber komponen instance**: `componentId`/`mainComponent` untuk `54:997` dan `54:1038` tidak dikembalikan; hanya nama `qlementine-icons:user-16` dan dua vector turunan yang terbaca.
- **Prototype/interaksi**: `reactions`, binding variabel/style, komentar/anotasi, constraint, dan auto-layout (`layoutMode`) tidak dikembalikan.
- **State UI**: tidak ditemukan/tidak dikembalikan informasi state hover, focus, active, disabled, loading, error, empty state, dropdown terbuka, checkbox, tooltip, atau modal tambah/edit/hapus.
- **Arti penanda pagination**: alasan "1" berwarna `#647182` dan urutan `1`, `2`, `...`, `7` untuk 6 baris data belum dapat diverifikasi.
- **Responsivitas/perilaku di luar 1440×1024** tidak tersedia.
- **Status data**: apakah pengulangan nama/jenis kelamin dan minimnya email merupakan data dummy belum dapat dipastikan.
- **Catatan error tool**:
  - Ping FigCraft berhasil (`connected: true`, latency 4 ms; server/plugin `0.1.0`), dokumen `TQA Darussalam (Copy)`, page `Page 1`, channel `design-1`.
  - `nodes get_batch` untuk 13 node internal sempat timeout dengan pesan `HANDLER_ERROR: Handler get_node_info_batch timed out after 25000ms`; diatasi dengan memecah batch menjadi kelompok kecil (≤22 node).
  - `nodes get` langsung pada empat vector turunan instance (`I54:997;14:14`, `I54:997;14:15`, `I54:1038;14:14`, `I54:1038;14:15`) gagal dengan `Plugin: HANDLER_ERROR: Unable to establish connection to Figma after 10 seconds... REST API fallback also failed: No file key available`; workaround: membaca instance induk `54:997`/`54:1038` dengan detail penuh sehingga geometri dan fill vector turunannya diperoleh.
  - `nodes get` pada `14:14` juga gagal koneksi dan tidak diperlukan karena data sudah diperoleh dari induk.
  - Tidak ada node internal lain yang gagal dibaca.

---

## 11. Status Audit

- **Koneksi**: FigCraft terhubung pada channel **`design-1`** (ping `connected: true`, latency 4 ms); file **TQA Darussalam (Copy)**, page **Page 1**, root **`Desktop - 7`** (`54:995`).
- **Jumlah node diperiksa**: **215 node unik** — 1 root + **134 child langsung** + **80 node internal**.
  - Distribusi: 50 `FRAME` (1 root + 31 langsung + 18 internal), 45 `RECTANGLE`, 54 `TEXT`, 63 `VECTOR` (2 langsung + 61 internal), 2 `INSTANCE`, 1 `GROUP`.
  - Kedalaman maksimum: 5 level di bawah root.
  - 0 node `visible: false`; 51 node memiliki fill `#ffffff` dengan `visible: false`.
- **Terverifikasi dari metadata**: identitas dan ukuran root; seluruh 134 child langsung (tipe, posisi, ukuran, fill/stroke, teks); seluruh 80 node internal (parent-child, geometri, fill/stroke); tipografi dan palet warna; radius/border/shadow; perhitungan jarak, overlap, offset; struktur frame bersarang empat lapis pada ikon aksi baris 4–6; duplikasi latar edit; hidden fill; perhitungan kontras dari nilai hex.
- **Belum terverifikasi**: render visual/glyph, clipping aktual, alignment teks, font family/size yang tidak dikembalikan, isi `image 6`, interaksi/state/prototype, binding variabel/style/komponen, komentar/anotasi, dan makna penanda pagination.
- **Ringkasan temuan**: **24 temuan terkonfirmasi dari metadata** dan **13 potensi masalah visual yang belum diverifikasi**; daftar informasi yang belum dapat diperoleh tercatat di bagian 10.
- **Perubahan**: audit dilakukan read-only; tidak ada perubahan pada desain Figma, source code Laravel/Blade/CSS/JavaScript, database, maupun commit Git.
- **Dokumentasi**: hasil audit disimpan di `docs/audit-figma/desktop-7.md`; `point.md` diperbarui dengan progres **7 dari 32 frame**. Frame berikutnya: **Desktop - 9** (`55:1310`) — belum diaudit dan tidak ada asumsi mengenai isi frame tersebut.
