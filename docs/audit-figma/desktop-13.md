# Audit Desain Figma — Halaman Jadwal Kelas Mutawassit A / Daftar Pertemuan (`Desktop - 13`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 13** (`80:2062`) · Tanggal audit: 2026-12-20.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan dilakukan menggunakan `nodes(method: "get")` per node/kelompok kecil, `nodes(method: "list")`, `get_mode`, dan `get_document_info`; laporan disusun dari metadata FigCraft. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9, **I** = §10, **J** = §9.2.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi 85 ms). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **43 child** dan **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**.

Sepuluh frame yang tercatat di `point.md` sebelumnya (Desktop - 1 s.d. 7, 9, 10, 11) semuanya ditemukan dengan nama dan Node ID yang cocok.

| No | Nama Frame | Node ID | Ukuran | Status sebelum audit Desktop - 13 |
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
| 11 | Desktop - 13 | `80:2062` | 1440×1024 | Belum diaudit (diaudit di dokumen ini) |
| 12 | Desktop - 14 | `87:2407` | 1440×1024 | Belum diaudit |
| 13 | Desktop - 15 | `87:2551` | 1440×1024 | Belum diaudit |
| 14 | Desktop - 16 | `88:2801` | 1440×1024 | Belum diaudit |
| 15 | Desktop - 17 | `95:140` | 1440×1024 | Belum diaudit |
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
- Sudah diaudit sebelum dokumen ini: **10** (Desktop - 1–7, 9, 10, 11).
- Belum diaudit sebelum dokumen ini: **22** (Desktop - 13–19, 21–25, 27–36).
- **Desktop - 8: tidak ditemukan.**
- **Desktop - 12: tidak ditemukan.**
- Nomor lain yang juga tidak ditemukan di Page 1: **Desktop - 20** dan **Desktop - 26**.
- Setelah audit Desktop - 13: progres **11 dari 32 frame**; frame berikutnya sesuai urutan Page 1 adalah **Desktop - 14 (`87:2407`)**.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` |
| Koneksi | `connected: true`, latensi 85 ms |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` (`get_document_info`: 43 child; `get_current_page` tidak dipakai untuk daftar frame karena berisiko `response_too_large`) |
| Page lain | `Wireframe Hitam-Putih` (`900:122`, 3 child) — tidak diaudit |
| Node root | `80:2062`, nama `Desktop - 13`, tipe `FRAME` |
| Posisi root di page | `(8180, 2391)` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| `strokeWeight` root | `1`, tetapi tidak ada `strokes` yang dikembalikan |
| Effects root | Tidak ada |
| `visible: false` | **0 node** — seluruh 162 node `visible: true` |
| Hidden fill | **25 node** (`#ffffff`, `visible:false`): 23 `FRAME` + 2 `INSTANCE` |
| Jumlah child langsung | **39 node** |
| Total node unik | **162 node** = 1 root + 39 child langsung + 122 node internal |
| Kedalaman maksimum | Level 4 di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 39; depth 2 = 109; depth 3 = 12; depth 4 = 1 |
| Node gagal diperoleh | **0 node unik** — seluruh 162 node berhasil dibaca |

Distribusi tipe seluruh 162 node:

| Tipe | Total |
|---|---:|
| `FRAME` | 24 |
| `RECTANGLE` | 34 |
| `INSTANCE` | 2 |
| `TEXT` | 66 |
| `VECTOR` | 31 |
| `GROUP` | 5 |
| **Total** | **162** |

- **0 node** `visible:false`; seluruh node visible true.
- **25 hidden fill** `#ffffff` (`visible:false` pada fill): `80:2064`, `80:2065`, `80:2069`, `80:2075`, `80:2087`, `80:2089`, `80:2091`, `80:2093`, `80:2095`, `80:2100`, `80:2102`, `80:2103`, `80:2108`, `80:2109`, `84:2382`, `84:2385`, `435:161`, `435:163`, `435:172`, `435:183`, `435:185`, `80:2132`, `84:2402`, `436:124`, `436:135`.
- **9 node tanpa fill**: 5 `GROUP` (`435:206`, `435:158`, `435:207`, `436:122`, `80:2104`) + 4 `VECTOR` stroke-only (`80:2070`, `80:2105`, `80:2106`, `80:2110`).
- Tidak ada `layoutMode`, padding Auto Layout, `itemSpacing`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.

## 2. Fungsi dan Isi Halaman (A)

Berdasarkan metadata yang ditemukan, `Desktop - 13` adalah halaman admin **Jadwal Kelas** dengan tab aktif **`Daftar Pertemuan (16)`** (`80:2122`, hijau) dan tab nonaktif **`Pengaturan Jadwal`** (`80:2121`, putih). Halaman menampilkan ringkasan kelas, ringkasan periode pertemuan, tabel **`Semua Jadwal`**, dan dua kelompok kontrol pagination.

- **Judul halaman**: `Jadwal Kelas Mutawassit A` dengan subjudul `Kelola data Jadwal TQA Darussalam` (`80:2111`).
- **Peran pengguna**: admin — akun `Admin\nwellyzahra@gmail.com` muncul di sidebar (`80:2068`) dan topbar (`80:2099`).
- **Sidebar**: background hijau `#0c6b53`; logo/image `80:2071` + frame/vector logo `80:2065`/`80:2066`; brand `TQA Darussalam` (`80:2067`); akun admin; hamburger `80:2069`; highlight menu `80:2072` `#2dd4c0`; menu Dashboard, Kelola User, Mata Pelajaran, **Kelola kelas**, **Kelola Jadwal** (teks aktif `80:2084`), Laporan, Logout; ikon menu.
- **Topbar**: tanggal `Kamis, 15 Oktober  2026` (`80:2098`, dua spasi), lonceng `80:2103`, instance user `80:2102`, akun admin `80:2099`, panah profil `80:2100`, garis pemisah `80:2107`.
- **Heading**: oval `80:2073` (`#e5f4f1`, r99, opacity 0.99), frame lingkaran `80:2108` + frame/vector panah `80:2109`/`80:2110`, teks judul `80:2111`.
- **Tab**: `Pengaturan Jadwal` nonaktif di kiri (`80:2121`/`80:2123`) dan `Daftar Pertemuan (16)` aktif di kanan (`80:2122`/`80:2124`).
- **Kartu ringkasan kelas `Group 32`** (`435:158`): `MUTAWASSIT B` (`435:160`), `R1 (Dalam Masjid)` (`435:167`), `Mapel : Tafsir` (`435:168`), `Guru : Welly` (`435:169`).
- **Kartu ringkasan periode `Group 34`** (`435:207`): `Jumlah Pertemuan ` (`80:2114`) = `16` (`80:2116`), `Sisa Pertemuan ` (`81:2199`) = `8` (`81:2201`), periode `Periode\nSenin, 6 Okt 2026 - Jum”at, 5 Des 2026` (`80:2131`).
- **Tabel `Group 33` — `Semua Jadwal`**:

| No | Tanggal | Hari | Waktu | Mapel | Guru | Sub Materi | Aksi |
|---:|---|---|---|---|---|---|---|
| 1 | `06 Okt 2026` | `Senin` | `14.00 - 16.00` | `Tahsin` | `Ustzh. Welly` | `Pengenalan huruf hijaiyah dan Tanda baca` | `Detail` |
| 2 | `13 Okt 2026` | `Selasa` | `14.00 - 16.00` | `Tafsir` | `Ustzh. Welly` | `Pengenalan huruf hijaiyah dan Tanda baca` | `Detail` |
| 3 | `20 Okt 2026` | `Rabu` | `14.00 - 16.00` | `Tahfiz` | `Ustzh. Welly` | `Pengenalan huruf hijaiyah dan Tanda baca` | `Detail` (dua teks bertumpuk: `84:2356` gelap, `142:1933` hijau) |

- **Pagination**: `Group 30` di dalam area kartu tabel (`y=944..1027.19` termasuk arrow/vector) dan pagination tambahan di dalam `Group 33` pada `y=1071..1153.19` yang berada di bawah batas root (`y=1024`).

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `80:2062` memiliki **39 child langsung**: 22 node sidebar, 6 topbar, 3 heading, 4 tab, dan 4 `GROUP` (`435:158`, `435:207`, `435:206`, `436:122`).
- **4 GROUP langsung root**:
  - `435:158` `Group 32` (`(417,333)`, `963×115`): **1 group + 15 turunan = 16 node area**.
  - `435:207` `Group 34` (`(417,462)`, `987×100`): **1 group + 12 turunan = 13 node area**.
  - `435:206` `Group 33` (`(336,579)`, `1119×527`): **1 group + 59 turunan = 60 node area** (57 child langsung; 2 frame arrow masing-masing 1 vector).
  - `436:122` `Group 30` (`(787,944)`, `245×36`): **1 group + 14 turunan = 15 node area** (6 rect, 4 teks, 2 frame arrow, 2 vector).
- **Rantai terdalam**: `435:207` → `80:2132` → `84:2402` → `84:2403` (depth 4).
- **Instance**: `80:2064` dan `80:2102` (keduanya `INSTANCE` dengan 2 vector turunan).
- **Frame kosong**: `435:172` `14×14` di `(657,372)`, hidden fill, **0 child**.
- **Frame ikon berlapis**: `80:2108` FRAME `99×99` `clipsContent:true` → `80:2109` FRAME `48×48` → `80:2110` VECTOR; `80:2103` FRAME `40×40` → `80:2104` GROUP → 2 vector.
- **Hidden fill 25 node**: 23 `FRAME` + 2 `INSTANCE` (daftar lengkap di §1).
- **Tidak ada** `layoutMode`, padding Auto Layout, `itemSpacing`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.

### 3.2 Pengelompokan konseptual child langsung root (39)

| Kelompok | Jumlah child langsung |
|---|---:|
| Sidebar (latar, logo frame/vector/image, brand, akun, hamburger, highlight, 7 menu teks, 6 frame ikon, 1 vector bebas) | 22 |
| Topbar (tanggal, akun, panah frame, user instance, lonceng frame/group/vector, garis) | 6 |
| Heading (oval, frame lingkaran, teks judul) | 3 |
| Tab (nonaktif bg+teks, aktif bg+teks) | 4 |
| `435:158` Group 32 | 1 |
| `435:207` Group 34 | 1 |
| `435:206` Group 33 | 1 |
| `436:122` Group 30 | 1 |
| **Total** | **39** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 13 (80:2062, FRAME 1440×1024, clipsContent:true, 39 child langsung)
├─ Sidebar (22 child): 80:2063 bg; 80:2064 INSTANCE user (+2 vector);
│  80:2065 FRAME logo (+80:2066 vector); 80:2071 image 6; 80:2067 brand;
│  80:2068 akun; 80:2069 FRAME hamburger (+80:2070 vector); 80:2072 highlight;
│  80:2074/2081/2082/2083/2084/2085/2086 menu; 80:2075/2087/2089/2091/2093/2095
│  frame ikon (+10 vector); 80:2080 vector bebas
├─ Topbar (6 child): 80:2098 tanggal; 80:2099 akun;
│  80:2100 FRAME panah (+80:2101 vector); 80:2102 INSTANCE user (+2 vector);
│  80:2103 FRAME lonceng (80:2104 GROUP → 2 vector); 80:2107 garis
├─ Heading (3 child): 80:2073 oval; 80:2108 FRAME lingkaran
│  (80:2109 FRAME → 80:2110 vector); 80:2111 teks
├─ Tab (4 child): 80:2121/80:2122 bg; 80:2123/80:2124 teks
├─ 435:158 GROUP Group 32 (15 turunan: card, ikon/vector, 4 teks)
├─ 435:207 GROUP Group 34 (12 turunan: card, ikon/vector bertingkat, 5 teks, 2 garis)
├─ 435:206 GROUP Group 33 (59 turunan: card, header bg, 3 divider, 3 tombol Detail,
│  25 teks data + 9 judul/header, 8 rect + 5 teks pagination, 2 frame arrow + 2 vector)
└─ 436:122 GROUP Group 30 (14 turunan: 6 rect, 4 teks, 2 frame arrow + 2 vector)
```

## 4. Inventaris Komponen Non-Teks (96 Node) (C)

> Seluruh **66 node `TEXT`** dirinci pada §5. Bagian ini memuat **96 node non-teks** = root 1 + 25 child langsung non-teks + 70 internal non-teks. Koordinat ditulis dalam koordinat root untuk child langsung root/GROUP langsung root; koordinat lokal terhadap parent untuk node di dalam FRAME/INSTANCE/GROUP internal (disebutkan bila absolut).

### 4.1 Child Langsung Root Non-Teks (25 node, termasuk 4 GROUP)

| No | Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti / Style |
|---:|---|---|---|---|---|---|
| 1 | `80:2063` | Rectangle 104 — background sidebar | RECTANGLE | (-22,-20) | 380×1110 | fill `#0c6b53`, r5; keluar root kiri 22, atas 20, bawah 66 |
| 2 | `80:2064` | qlementine-icons:user-16 — ikon user sidebar | INSTANCE | (27,249) | 61×55 | hidden fill `#ffffff`; clip false; 2 vector |
| 3 | `80:2065` | icon-park-solid:round — logo frame | FRAME | (122,114) | 69×69 | hidden fill `#ffffff`; clip true; 1 vector |
| 4 | `80:2071` | image 6 — logo/image | RECTANGLE | (108,109) | 98×63 | fill `IMAGE` (isi tidak terbaca) |
| 5 | `80:2069` | hamburger frame | FRAME | (20,26) | 54×54 | hidden fill `#ffffff`; clip true; 1 vector |
| 6 | `80:2072` | Rectangle 202 — highlight menu | RECTANGLE | (-9,614) | 345×71 | fill `#2dd4c0`, r5; keluar kiri root 9 |
| 7 | `80:2075` | frame ikon menu Dashboard | FRAME | (34,339) | 46×46 | hidden fill `#ffffff`; clip true; 4 vector |
| 8 | `80:2087` | frame ikon menu | FRAME | (39,483) | 41×41 | hidden fill `#ffffff`; clip true; 1 vector |
| 9 | `80:2089` | frame ikon menu | FRAME | (42,558) | 36×36 | hidden fill `#ffffff`; clip true; 1 vector |
| 10 | `80:2091` | frame ikon menu | FRAME | (43,635) | 36×36 | hidden fill `#ffffff`; clip true; 1 vector |
| 11 | `80:2093` | frame ikon menu | FRAME | (51,706) | 29×29 | hidden fill `#ffffff`; clip true; 1 vector |
| 12 | `80:2095` | frame ikon menu | FRAME | (43,771) | 37×37 | hidden fill `#ffffff`; clip true; 2 vector |
| 13 | `80:2080` | Vector — ikon menu bebas | VECTOR | (37,417) | 46×35 | fill `#ffffff`, tanpa frame induk |
| 14 | `80:2100` | weui:arrow-outlined — panah topbar | FRAME | (1425,48) | 23×46 | hidden fill `#ffffff`; clip true; 1 vector; keluar kanan root 8 |
| 15 | `80:2102` | qlementine-icons:user-16 — ikon user topbar | INSTANCE | (1084,33) | 49×48 | hidden fill `#ffffff`; clip false; 2 vector |
| 16 | `80:2103` | akar-icons:bell — lonceng | FRAME | (1010,38) | 40×40 | hidden fill `#ffffff`; clip true; 1 GROUP → 2 vector |
| 17 | `80:2107` | Rectangle 128 — garis topbar | RECTANGLE | (358,115) | 1082×2 | fill `#dce2e7`, r0 |
| 18 | `80:2073` | Rectangle 182 — oval heading | RECTANGLE | (410,144) | 78×71 | fill `#e5f4f1`, r99, opacity `0.99` |
| 19 | `80:2108` | icon-park-solid:round — frame lingkaran heading | FRAME | (393,130) | 99×99 | hidden fill `#ffffff`; r60; clip true; 1 FRAME → 1 vector |
| 20 | `80:2121` | tab nonaktif background | RECTANGLE | (416,265) | 264×57 | fill `#ffffff`, stroke `#dce2e7` sw1, r7 |
| 21 | `80:2122` | tab aktif background | RECTANGLE | (680,265) | 264×57 | fill + stroke `#0c6b53` sw1, r7 |
| 22 | `435:158` | Group 32 — ringkasan kelas | GROUP | (417,333) | 963×115 | 15 turunan; lihat §4.2 A |
| 23 | `435:207` | Group 34 — ringkasan periode | GROUP | (417,462) | 987×100 | 12 turunan; lihat §4.2 B |
| 24 | `435:206` | Group 33 — kartu/tabel + pagination bawah | GROUP | (336,579) | 1119×527 | 59 turunan; bbox tidak memuat semua anak; lihat §4.2 D |
| 25 | `436:122` | Group 30 — pagination dalam kartu | GROUP | (787,944) | 245×36 | 14 turunan; lihat §4.2 E |

### 4.2 Node Internal Non-Teks (70 node)

#### A. Keturunan non-teks `435:158` Group 32 (11 node; koordinat absolut root)

| No | Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Style |
|---:|---|---|---|---|---|---|
| 1 | `435:159` | Rectangle 132 — card | RECTANGLE | (417,333) | 963×115 | fill `#ffffff`, stroke `#dce2e7` sw1, r10; DROP_SHADOW `#61b55c80` r4 offset (0,4) opacity 0.5 |
| 2 | `435:161` | icon-park-solid:round — lingkaran ikon | FRAME | (425,346) | 85×85 | hidden fill `#ffffff`; clip true; 1 vector |
| 3 | `435:162` | Vector | VECTOR | lokal (7.083,7.083) di `435:161` | 70.833×70.833 | fill `#e5f4f1` |
| 4 | `435:163` | fluent:conference-room-16-filled | FRAME | (440,361) | 55×55 | hidden fill `#ffffff`; clip true; 1 vector |
| 5 | `435:164` | Vector | VECTOR | lokal (10.3125,6.8756) di `435:163` | 34.375×41.238 | fill `#0c6b53` |
| 6 | `435:165` | Vector | VECTOR | (521,372) | 13×14 | fill `#000000` |
| 7 | `435:172` | boxicons:user-filled | FRAME | (657,372) | 14×14 | hidden fill `#ffffff`; clip true; **0 child** |
| 8 | `435:183` | at-icons:book-open | FRAME | (519,394) | 16×16 | hidden fill `#ffffff`; clip true; 1 vector |
| 9 | `435:184` | Vector | VECTOR | lokal (1,3.0698) di `435:183` | 14×9.93 | fill `#000000` |
| 10 | `435:185` | iconamoon:profile-fill | FRAME | (520,413) | 17×17 | hidden fill `#ffffff`; clip true; 1 vector |
| 11 | `435:186` | Vector | VECTOR | lokal (2.125,2.125) di `435:185` | 12.75×12.75 | fill `#000000` |

#### B. Keturunan non-teks `435:207` Group 34 (7 node; koordinat absolut root)

| No | Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Style |
|---:|---|---|---|---|---|---|
| 1 | `80:2113` | Rectangle 184 — card | RECTANGLE | (417,462) | 961.939×100 | fill `#ffffff`, stroke `#dce2e7` sw1, r10; DROP_SHADOW `#61b55c80` r4 offset (0,4) opacity 0.5 |
| 2 | `80:2130` | Rectangle 185 — kotak ikon | RECTANGLE | (448.808,476) | 75.182×71 | fill `#e5f4f1`, r20 |
| 3 | `80:2132` | fluent:conference-room-16-filled | FRAME | (458.918,484.501) | 53.997×53.997 | hidden fill `#ffffff`; clip true; 1 child `84:2402` |
| 4 | `84:2402` | fluent:calendar-agenda-clock-16-filled | FRAME | lokal (0,0) di `80:2132` | 51×51 | hidden fill `#ffffff`; clip true; 1 vector |
| 5 | `84:2403` | Vector | VECTOR | lokal (6.375,6.375) di `84:2402` | 44.625×44.625 | fill `#0c6b53` |
| 6 | `80:2135` | Rectangle 187 — garis hitam | RECTANGLE | (941.344,473) | 78×1.9277 | fill `#000000`, r5 |
| 7 | `81:2203` | Rectangle 203 — garis hitam | RECTANGLE | (1164.961,473) | 78×1.9277 | fill `#000000`, r5 |

#### C. Keturunan non-teks `436:122` Group 30 — pagination (10 node; koordinat absolut root)

| No | Node ID | Nama | Tipe | Posisi | Ukuran | Style |
|---:|---|---|---|---|---|---|
| 1 | `436:134` | Rectangle 106 | RECTANGLE | (787,945) | 35×33 | fill `#ffffff`, stroke `#000000` sw1, r2 |
| 2 | `436:132` | Rectangle 174 | RECTANGLE | (829,945) | 35×33 | fill `#ffffff`, stroke `#000000` sw1, r2 |
| 3 | `436:130` | Rectangle 175 | RECTANGLE | (871,945) | 35×33 | fill `#ffffff`, stroke `#000000` sw1, r2 |
| 4 | `436:128` | Rectangle 176 | RECTANGLE | (913,945) | 35×33 | fill `#ffffff`, stroke `#000000` sw1, r2 |
| 5 | `436:126` | Rectangle 177 | RECTANGLE | (955,945) | 35×33 | fill `#ffffff`, stroke `#000000` sw1, r2 |
| 6 | `436:123` | Rectangle 178 | RECTANGLE | (997,945) | 35×33 | fill `#ffffff`, stroke `#000000` sw1, r2 |
| 7 | `436:124` | weui:arrow-outlined — arrow kanan | FRAME | (1007,944) | 18×36 | hidden fill `#ffffff`; clip true; 1 vector `436:125` |
| 8 | `436:125` | Vector | VECTOR | lokal (14.3789,27.735) di `436:124` | 10.7009×19.455 | fill `#465362`; keluar kanan frame 7.08, bawah 11.19 |
| 9 | `436:135` | weui:arrow-outlined — arrow kiri | FRAME | (812,980) | 18×36 | hidden fill `#ffffff`; clip true; 1 vector `436:136` |
| 10 | `436:136` | Vector | VECTOR | lokal (14.3789,27.735) di `436:135` | 10.7009×19.455 | fill `#465362`; keluar kanan frame 7.08, bawah 11.19 |

#### D. Keturunan non-teks `435:206` Group 33 — kartu/tabel + pagination bawah (20 node; koordinat absolut root)

| No | Node ID | Nama | Tipe | Posisi | Ukuran | Style |
|---:|---|---|---|---|---|---|
| 1 | `81:2240` | Rectangle 194 — card tabel | RECTANGLE | (412,579) | 998×415 | fill `#ffffff`, stroke `#dce2e7` sw1, r10; DROP_SHADOW `#61b55c80` r4 offset (0,4) opacity 0.5 |
| 2 | `81:2243` | Rectangle 195 — header bg | RECTANGLE | (413,656) | 998×77 | fill `#f1f7f5`, r10 |
| 3 | `81:2241` | Rectangle 196 — divider | RECTANGLE | (1403,799) | 986×2 | fill `#e9edf0`, r5 |
| 4 | `81:2242` | Rectangle 197 — divider | RECTANGLE | (1403,865) | 986×2 | fill `#e9edf0`, r5 |
| 5 | `84:2290` | Rectangle 200 — divider | RECTANGLE | (1403,931) | 986×2 | fill `#e9edf0`, r5 |
| 6 | `142:1947` | Rectangle 218 — tombol Detail baris 1 | RECTANGLE | (1316,750) | 74×34 | fill `#e5f4f1`, r7 |
| 7 | `142:1939` | Rectangle 216 — tombol Detail baris 2 | RECTANGLE | (1316,814) | 74×34 | fill `#e5f4f1`, r7 |
| 8 | `142:1941` | Rectangle 217 — tombol Detail baris 3 | RECTANGLE | (1316,880) | 74×34 | fill `#e5f4f1`, r7 |
| 9 | `84:2366` | Rectangle 106 — kotak pagination | RECTANGLE | (764,1071) | 35×33 | fill `#ffffff`, stroke `#000000` sw1, r2; identik dengan `84:2368` |
| 10 | `84:2368` | Rectangle 207 — kotak pagination duplikat | RECTANGLE | (764,1071) | 35×33 | fill `#ffffff`, stroke `#000000` sw1, r2; identik dengan `84:2366` |
| 11 | `84:2380` | Rectangle 213 — kotak pagination | RECTANGLE | (803,1071) | 35×33 | fill `#ffffff`, stroke `#000000` sw1, r2 |
| 12 | `84:2378` | Rectangle 212 — kotak pagination | RECTANGLE | (842,1071) | 35×33 | fill `#ffffff`, stroke `#000000` sw1, r2 |
| 13 | `84:2376` | Rectangle 211 — kotak pagination | RECTANGLE | (881,1071) | 35×33 | fill `#ffffff`, stroke `#000000` sw1, r2 |
| 14 | `84:2374` | Rectangle 210 — kotak pagination | RECTANGLE | (920,1071) | 35×33 | fill `#ffffff`, stroke `#000000` sw1, r2 |
| 15 | `84:2372` | Rectangle 209 — kotak pagination | RECTANGLE | (959,1071) | 35×33 | fill `#ffffff`, stroke `#000000` sw1, r2 |
| 16 | `84:2370` | Rectangle 208 — kotak pagination | RECTANGLE | (998,1071) | 35×33 | fill `#ffffff`, stroke `#000000` sw1, r2 |
| 17 | `84:2382` | weui:arrow-outlined — arrow kiri | FRAME | (787,1106) | 18×36 | hidden fill `#ffffff`; clip true; 1 vector `84:2383` |
| 18 | `84:2383` | Vector | VECTOR | lokal (14.3789,27.735) di `84:2382` | 10.7009×19.455 | fill `#465362`; keluar kanan frame 7.08, bawah 11.19 |
| 19 | `84:2385` | weui:arrow-outlined — arrow kanan | FRAME | (1005,1106) | 18×36 | hidden fill `#ffffff`; clip true; 1 vector `84:2386` |
| 20 | `84:2386` | Vector | VECTOR | lokal (14.3789,27.735) di `84:2385` | 10.7009×19.455 | fill `#465362`; keluar kanan frame 7.08, bawah 11.19 |

#### E. Keturunan non-teks Sidebar, Topbar, dan Heading (22 node; koordinat lokal terhadap parent)

| No | Parent | Node ID | Tipe / Peran | Posisi lokal | Ukuran | Style |
|---:|---|---|---|---|---|---|
| 1 | `80:2064` | `I80:2064;14:14` | VECTOR | (19.0625,13.75) | 22.875×20.625 | fill `#ffffff` |
| 2 | `80:2064` | `I80:2064;14:15` | VECTOR | (0,0) | 61×55 | fill `#ffffff` |
| 3 | `80:2065` | `80:2066` | VECTOR | (5.75,5.75) | 57.5×57.5 | stroke `#ffffff` sw2 (fill `#ffffff`) |
| 4 | `80:2069` | `80:2070` | VECTOR | (6.75,11.25) | 40.5×31.5 | stroke `#ffffff` sw5, tanpa fill |
| 5 | `80:2075` | `80:2076` | VECTOR | (24.917,5.75) | 15.333×19.167 | fill `#ffffff` |
| 6 | `80:2075` | `80:2077` | VECTOR | (5.75,5.75) | 15.333×11.5 | fill `#ffffff` |
| 7 | `80:2075` | `80:2078` | VECTOR | (24.917,28.75) | 15.333×11.5 | fill `#ffffff` |
| 8 | `80:2075` | `80:2079` | VECTOR | (5.75,21.083) | 15.333×19.167 | fill `#ffffff` |
| 9 | `80:2087` | `80:2088` | VECTOR | (3.417,6.833) | 35.875×30.754 | fill `#ffffff` |
| 10 | `80:2089` | `80:2090` | VECTOR | (6,3) | 24×29.999 | fill `#ffffff` |
| 11 | `80:2091` | `80:2092` | VECTOR | (2.25,5.625) | 31.5×24.75 | fill `#ffffff` |
| 12 | `80:2093` | `80:2094` | VECTOR | (0,0) | 27.188×27.188 | fill `#ffffff` |
| 13 | `80:2095` | `80:2096` | VECTOR | (17.344,6.552) | 13.104×23.896 | fill `#ffffff` |
| 14 | `80:2095` | `80:2097` | VECTOR | (5.394,12.11) | 18.674×12.764 | fill `#ffffff` |
| 15 | `80:2100` | `80:2101` | VECTOR | (18.373,35.439) | 13.673×24.859 | fill `#465362`; keluar kanan frame 9.046, bawah 14.298 |
| 16 | `80:2102` | `I80:2102;14:14` | VECTOR | (15.313,12) | 18.375×18 | fill `#0c6b53` |
| 17 | `80:2102` | `I80:2102;14:15` | VECTOR | (0,0) | 49×48 | fill `#0c6b53` |
| 18 | `80:2103` | `80:2104` | GROUP | (6.666,3.333) | 26.667×33.333 | 2 vector turunan |
| 19 | `80:2104` | `80:2105` | VECTOR | (6.666,8.333) | 26.667×28.333 | stroke `#465362` sw2, tanpa fill |
| 20 | `80:2104` | `80:2106` | VECTOR | (16.667,3.333) | 6.667×5 | stroke `#465362` sw2, tanpa fill |
| 21 | `80:2108` | `80:2109` | FRAME | (80,26) | 48×48 | hidden fill `#ffffff`; clip true; 1 vector; keluar kanan parent 29 |
| 22 | `80:2109` | `80:2110` | VECTOR | (8,10) | 32×28 | stroke `#0c6b53` sw4, tanpa fill; keluar kanan parent 21 (absolut) |

**Rekap inventaris non-teks**: root 1 + child langsung 25 + internal 70 (A 11 + B 7 + C 10 + D 20 + E 22) = **96 node**; ditambah 66 `TEXT` = **162 node**.

## 5. Tipografi dan Seluruh Teks (66 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 66 teks

- **Font family**: **65 teks memakai Poppins**; **1 teks (`80:2131`) tidak mengembalikan `fontName`**.
- **Weight/style**: **44 SemiBold**, **10 Bold**, **9 Medium**, **2 ExtraBold**, **1 tidak dikembalikan** (`80:2131`).
- **Font size**: 25 (1), 24 (1), 21 (7), 20 (4), 18 (17), 17 (2), 16 (21), 15 (4), 12 (3), 11 (3); **tidak dikembalikan (3)**: `80:2068`, `80:2099`, `80:2111`.
- **Line height**: `AUTO` untuk 65 teks; `PIXELS: 28` hanya untuk `80:2131`.
- **Letter spacing**: `PERCENT: 0` untuk seluruh 66 teks.
- **Text auto resize**: `NONE` untuk 63 teks; `HEIGHT` untuk 3 teks (`80:2111`, `435:160`, `80:2131`).
- **Text truncation**: `DISABLED`; `maxLines: null` untuk seluruh 66 teks.
- **Alignment**: `textAlignHorizontal` dan `textAlignVertical` tidak dikembalikan untuk seluruh **66 teks**.
- **Fill**: seluruh teks visible, opacity 1; warna dirinci di tabel.
- **Bounding box** di bawah adalah text box/line box dari metadata, **bukan** batas glyph aktual.

### 5.2 Teks Child Langsung Root (14 teks; koordinat absolut root)

| No | Node ID | Teks persis | Font / Weight | Size | Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---:|---|---|---|
| 1 | `80:2067` | `TQA Darussalam` | Poppins SemiBold | 25 | `#ffffff` | (74,191); 246×52 | brand sidebar |
| 2 | `80:2068` | `Admin\nwellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#ffffff` | (110,243); 218×79 | akun sidebar |
| 3 | `80:2074` | `Dashboard` | Poppins SemiBold | 21 | `#ffffff` | (108,346); 246×52 | menu |
| 4 | `80:2081` | `Kelola User` | Poppins SemiBold | 21 | `#ffffff` | (110,422); 246×52 | menu |
| 5 | `80:2082` | `Mata Pelajaran` | Poppins SemiBold | 21 | `#ffffff` | (112,491); 246×52 | menu |
| 6 | `80:2083` | `Kelola kelas` | Poppins SemiBold | 21 | `#ffffff` | (108,562); 246×52 | menu |
| 7 | `80:2084` | `Kelola Jadwal` | Poppins SemiBold | 21 | `#ffffff` | (108,638); 246×52 | menu aktif (di atas highlight) |
| 8 | `80:2085` | `Laporan` | Poppins SemiBold | 21 | `#ffffff` | (108,704); 246×52 | menu |
| 9 | `80:2086` | `Logout` | Poppins SemiBold | 21 | `#ffffff` | (110,773); 246×52 | menu |
| 10 | `80:2098` | `Kamis, 15 Oktober  2026` | Poppins SemiBold | 24 | `#182433` | (393,47); 297×38 | dua spasi sebelum `2026` |
| 11 | `80:2099` | `Admin\nwellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#182433` | (1152,26); 218×79 | akun topbar |
| 12 | `80:2111` | `Jadwal Kelas Mutawassit A\nKelola data Jadwal TQA Darussalam` | Poppins SemiBold | tidak dikembalikan | `#182433` | (524,144); 557×71 | `textAutoResize:HEIGHT` |
| 13 | `80:2123` | `Pengaturan Jadwal` | Poppins SemiBold | 17 | `#465362` | (460,280); 204×29 | tab nonaktif |
| 14 | `80:2124` | `Daftar Pertemuan (16)` | Poppins SemiBold | 17 | `#ffffff` | (710,279); 204×29 | tab aktif |

### 5.3 Teks `435:158` Group 32 (4 teks; koordinat absolut root)

| No | Node ID | Teks persis | Font / Weight | Size | Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---:|---|---|---|
| 15 | `435:160` | `MUTAWASSIT B` | Poppins Bold | 20 | `#182433` | (519,339); 286×30 | `textAutoResize:HEIGHT` |
| 16 | `435:167` | `R1 (Dalam Masjid)` | Poppins SemiBold | 11 | `#182433` | (548,371); 110×16 | |
| 17 | `435:168` | `Mapel : Tafsir` | Poppins SemiBold | 11 | `#182433` | (547,394); 110×16 | |
| 18 | `435:169` | `Guru : Welly` | Poppins SemiBold | 11 | `#182433` | (548,414); 110×16 | |

### 5.4 Teks `435:207` Group 34 (5 teks; koordinat absolut root)

| No | Node ID | Teks persis | Font / Weight | Size | Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---:|---|---|---|
| 19 | `80:2114` | `Jumlah Pertemuan ` | Poppins SemiBold | 16 | `#182433` | (974.115,480); 197.593×16 | trailing space |
| 20 | `81:2199` | `Sisa Pertemuan ` | Poppins SemiBold | 16 | `#182433` | (1206.407,480); 197.593×16 | trailing space |
| 21 | `80:2116` | `16` | Poppins ExtraBold | 20 | `#182433` | (1030.983,512); 29.88×26 | nilai Jumlah Pertemuan |
| 22 | `81:2201` | `8` | Poppins ExtraBold | 20 | `#182433` | (1254.601,512); 29.88×26 | nilai Sisa Pertemuan |
| 23 | `80:2131` | `Periode\nSenin, 6 Okt 2026 - Jum”at, 5 Des 2026` | tidak dikembalikan | 16 | `#182433` | (548,482); 324×56 | `lineHeight:PIXELS 28`; `HEIGHT`; karakter `”` pada `Jum”at` |

### 5.5 Teks `436:122` Group 30 — pagination (4 teks; koordinat absolut root)

| No | Node ID | Teks persis | Font / Weight | Size | Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---:|---|---|---|
| 24 | `436:133` | `1` | Poppins Medium | 18 | `#182433` | (833,950); 28×23 | berada di kotak ke-2 |
| 25 | `436:131` | `2` | Poppins Medium | 18 | `#182433` | (875,950); 28×23 | berada di kotak ke-3 |
| 26 | `436:129` | `...` | Poppins Medium | 18 | `#182433` | (917,945); 28×23 | lebih tinggi 5 px dari `1`/`2`/`7` |
| 27 | `436:127` | `7` | Poppins Medium | 18 | `#182433` | (957,949); 28×23 | berada di kotak ke-5 |

### 5.6 Teks `435:206` Group 33 — tabel dan pagination bawah (39 teks; koordinat absolut root)

| No | Node ID | Teks persis | Font / Weight | Size | Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---:|---|---|---|
| 28 | `81:2244` | `Semua Jadwal` | Poppins Bold | 20 | `#647182` | (406,604); 218×52 | judul tabel |
| 29 | `81:2276` | `No` | Poppins Bold | 18 | `#ffffff` | (336,679); 218×52 | header; putih di area terang |
| 30 | `81:2278` | `Tanggal` | Poppins Bold | 18 | `#0c6b53` | (421,679); 218×52 | header |
| 31 | `81:2245` | `Hari` | Poppins Bold | 18 | `#0c6b53` | (532,679); 218×52 | header |
| 32 | `81:2246` | `Waktu` | Poppins Bold | 18 | `#0c6b53` | (639,679); 218×52 | header |
| 33 | `81:2247` | `Mata \nPelajaran` | Poppins Bold | 18 | `#0c6b53` | (770,669); 218×52 | header; spasi sebelum newline |
| 34 | `81:2248` | `Guru \nPengajar` | Poppins Bold | 18 | `#0c6b53` | (898,669); 218×52 | header; spasi sebelum newline |
| 35 | `81:2280` | `Sub Materi` | Poppins Bold | 18 | `#0c6b53` | (1057,685); 218×52 | header |
| 36 | `81:2249` | `Aksi` | Poppins Bold | 18 | `#0c6b53` | (1237,685); 218×52 | header; melewati kanan card/root |
| 37 | `81:2282` | `1` | Poppins SemiBold | 16 | `#182433` | (439,751); 33×34 | nomor baris 1 |
| 38 | `81:2284` | `06 Okt 2026` | Poppins SemiBold | 16 | `#182433` | (482,752); 128×34 | baris 1 |
| 39 | `81:2259` | `Senin` | Poppins SemiBold | 16 | `#182433` | (617,752); 61×34 | baris 1 |
| 40 | `81:2251` | `14.00 - 16.00` | Poppins SemiBold | 16 | `#182433` | (700,753); 128×34 | baris 1 |
| 41 | `81:2253` | `Tahsin` | Poppins SemiBold | 16 | `#182433` | (846,752); 128×34 | baris 1 |
| 42 | `996:191` | `Ustzh. Welly` | Poppins SemiBold | 16 | `#182433` | (971,749); 128×34 | baris 1 |
| 43 | `996:197` | `Pengenalan huruf hijaiyah dan Tanda baca` | Poppins SemiBold | 12 | `#182433` | (1117,747); 176×45 | baris 1 |
| 44 | `142:1949` | `Detail` | Poppins SemiBold | 15 | `#0c6b53` | (1330,756); 56×25 | baris 1 |
| 45 | `84:2298` | `2` | Poppins SemiBold | 16 | `#182433` | (439,822); 33×34 | nomor baris 2 |
| 46 | `84:2306` | `13 Okt 2026` | Poppins SemiBold | 16 | `#182433` | (482,821); 128×34 | baris 2 |
| 47 | `84:2314` | `Selasa` | Poppins SemiBold | 16 | `#182433` | (617,819); 61×34 | baris 2 |
| 48 | `81:2252` | `14.00 - 16.00` | Poppins SemiBold | 16 | `#182433` | (700,820); 128×34 | baris 2 |
| 49 | `81:2254` | `Tafsir` | Poppins SemiBold | 16 | `#182433` | (850,820); 128×34 | baris 2 |
| 50 | `996:193` | `Ustzh. Welly` | Poppins SemiBold | 16 | `#182433` | (971,820); 128×34 | baris 2 |
| 51 | `996:199` | `Pengenalan huruf hijaiyah dan Tanda baca` | Poppins SemiBold | 12 | `#182433` | (1116,822); 176×45 | baris 2; bbox berakhir y=867 |
| 52 | `142:1945` | `Detail` | Poppins SemiBold | 15 | `#0c6b53` | (1330,819); 56×25 | baris 2 |
| 53 | `84:2300` | `3` | Poppins SemiBold | 16 | `#182433` | (439,885); 33×34 | nomor baris 3 |
| 54 | `84:2308` | `20 Okt 2026` | Poppins SemiBold | 16 | `#182433` | (482,884); 128×34 | baris 3 |
| 55 | `84:2316` | `Rabu` | Poppins SemiBold | 16 | `#182433` | (617,884); 61×34 | baris 3 |
| 56 | `84:2322` | `14.00 - 16.00` | Poppins SemiBold | 16 | `#182433` | (700,885); 128×34 | baris 3 |
| 57 | `84:2328` | `Tahfiz` | Poppins SemiBold | 16 | `#182433` | (850,886); 128×34 | baris 3 |
| 58 | `996:195` | `Ustzh. Welly` | Poppins SemiBold | 16 | `#182433` | (974,882); 128×34 | baris 3 |
| 59 | `996:201` | `Pengenalan huruf hijaiyah dan Tanda baca` | Poppins SemiBold | 12 | `#182433` | (1117,882); 176×45 | baris 3 |
| 60 | `84:2356` | `Detail` | Poppins SemiBold | 15 | `#182433` | (1330,884); 56×25 | duplikat baris 3 (warna gelap) |
| 61 | `142:1933` | `Detail` | Poppins SemiBold | 15 | `#0c6b53` | (1330,884); 56×25 | duplikat baris 3 (warna hijau) |
| 62 | `84:2388` | `1` | Poppins Medium | 18 | `#182433` | (807,1075); 28×23 | pagination bawah |
| 63 | `84:2390` | `2` | Poppins Medium | 18 | `#182433` | (846,1075); 28×23 | pagination bawah |
| 64 | `84:2396` | `3` | Poppins Medium | 18 | `#182433` | (885,1075); 28×23 | pagination bawah |
| 65 | `84:2392` | `...` | Poppins Medium | 18 | `#182433` | (924,1071); 28×23 | pagination bawah |
| 66 | `84:2394` | `10` | Poppins Medium | 18 | `#182433` | (964,1075); 28×23 | pagination bawah |

**Rekap teks**: root 14 + Group 32 4 + Group 34 5 + Group 30 4 + Group 33 39 = **66 teks**.

### 5.7 Catatan tipografi dan copy (fakta metadata)

- Tiga teks memakai `textAutoResize:HEIGHT`: `80:2111`, `435:160`, `80:2131`; 63 teks lain `NONE`.
- `80:2131` memakai `lineHeight:PIXELS 28`; 65 teks lain `AUTO`.
- Anomali copy:
  - `80:2098`: `Kamis, 15 Oktober  2026` — dua spasi sebelum `2026`.
  - `80:2114`: `Jumlah Pertemuan ` dan `81:2199`: `Sisa Pertemuan ` — trailing space.
  - `80:2131`: `Jum”at` memakai typographic right double quote `”` dan newline setelah `Periode`.
  - `81:2247`: `Mata \nPelajaran` dan `81:2248`: `Guru \nPengajar` — spasi sebelum newline.
  - `80:2083`: `Kelola kelas` (huruf `k` kecil).
  - Tiga baris data memakai teks Sub Materi identik `Pengenalan huruf hijaiyah dan Tanda baca`.
  - Baris 3 memiliki dua teks `Detail` identik di koordinat sama: `84:2356` (`#182433`) dan `142:1933` (`#0c6b53`).
- Karena seluruh `textAlign*` tidak dikembalikan, kecukupan ruang dan posisi glyph aktual belum dapat dipastikan tanpa render.

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

Distribusi fill dari seluruh 162 node:

| Warna / tipe fill | Jumlah | Penggunaan utama |
|---|---:|---|
| `#f9fafc` | 1 | background root |
| `#0c6b53` | 16 | sidebar, tab aktif, ikon, header tabel, teks tabel, Detail |
| `#ffffff` **visible** | 43 | kartu, kotak pagination, teks putih, ikon putih |
| `#ffffff` **hidden** (`visible:false`) | 25 | hidden fill pada 23 `FRAME` + 2 `INSTANCE` |
| `IMAGE` | 1 | `80:2071` image 6 |
| `#2dd4c0` | 1 | highlight menu `80:2072` |
| `#e5f4f1` | 6 | oval heading, ikon/box, tombol Detail, kotak ikon periode |
| `#182433` | 43 | teks utama/data |
| `#465362` | 6 | teks tab nonaktif (`80:2123`) + 5 vector panah (topbar/pagination) |
| `#dce2e7` | 1 | garis topbar `80:2107` |
| `#e9edf0` | 3 | divider tabel `81:2241`, `81:2242`, `84:2290` |
| `#f1f7f5` | 1 | header bg `81:2243` |
| `#647182` | 1 | teks `Semua Jadwal` `81:2244` |
| `#000000` | 5 | 3 vector ikon + 2 garis `80:2135`, `81:2203` |

Catatan:
- 25 hidden fill seluruhnya `#ffffff`; ini status properti fill, bukan node `visible:false`.
- 9 node tidak memiliki fill: 5 `GROUP` + 4 `VECTOR` stroke-only (`80:2070`, `80:2105`, `80:2106`, `80:2110`).
- Tidak ada node `visible:false`.

### 6.2 Stroke

Terdapat **24 node** dengan stroke:

| Warna / strokeWeight | Jumlah | Node |
|---|---:|---|
| `#000000` sw1 | 14 | `84:2366`, `84:2368`, `84:2370`, `84:2372`, `84:2374`, `84:2376`, `84:2378`, `84:2380`, `436:123`, `436:126`, `436:128`, `436:130`, `436:132`, `436:134` (14 kotak pagination) |
| `#dce2e7` sw1 | 4 | `80:2121`, `435:159`, `80:2113`, `81:2240` |
| `#0c6b53` sw1 | 1 | `80:2122` |
| `#0c6b53` sw4 | 1 | `80:2110` |
| `#465362` sw2 | 2 | `80:2105`, `80:2106` |
| `#ffffff` sw2 | 1 | `80:2066` |
| `#ffffff` sw5 | 1 | `80:2070` |

### 6.3 Radius

| Radius | Jumlah node | Contoh node |
|---|---:|---|
| `0` | 58 | root, frame/vector |
| `2` | 14 | seluruh kotak pagination |
| `5` | 7 | sidebar, highlight, 3 divider, 2 garis hitam |
| `7` | 5 | 2 tab, 3 tombol Detail |
| `10` | 4 | card `435:159`, `80:2113`, `81:2240`, header `81:2243` |
| `20` | 1 | `80:2130` |
| `60` | 1 | `80:2108` |
| `99` | 1 | `80:2073` |
| Tanpa properti radius | 71 | 66 `TEXT` + 5 `GROUP` |

### 6.4 Shadow dan effects

- Hanya **3 node** memiliki effects, semuanya identik:
  - `81:2240` (card tabel), `435:159` (card ringkasan kelas), `80:2113` (card ringkasan periode).
  - `DROP_SHADOW`, visible `true`, radius `4`, warna `#61b55c80`, opacity `0.5`, offset `(0,4)`.
- Opacity non-default: `80:2073` opacity `0.9900000095367432`; node lain opacity 1.
- Root dan node lain tidak mengembalikan effects.

### 6.5 Warna per area

| Area | Warna yang ditemukan |
|---|---|
| Sidebar | background `#0c6b53`; highlight `#2dd4c0`; teks/ikon menu `#ffffff`; ikon user instance `#ffffff` |
| Topbar | teks `#182433`; garis `#dce2e7`; ikon user `#0c6b53`; lonceng/panah `#465362` |
| Heading | oval `#e5f4f1`; ikon `#0c6b53`; teks `#182433` |
| Tab | nonaktif `#ffffff` + stroke `#dce2e7` + teks `#465362`; aktif `#0c6b53` + teks `#ffffff` |
| Kartu ringkasan kelas | card `#ffffff` + stroke `#dce2e7`; lingkaran ikon `#e5f4f1`; ikon ruang `#0c6b53`; teks `#182433`; vector hitam `#000000` |
| Kartu ringkasan periode | card `#ffffff` + stroke `#dce2e7`; kotak ikon `#e5f4f1`; ikon `#0c6b53`; teks `#182433`; 2 garis hitam `#000000` |
| Tabel | card `#ffffff` + stroke `#dce2e7`; header bg `#f1f7f5`; header teks `#0c6b53` kecuali `No` `#ffffff`; judul `#647182`; data `#182433`; divider `#e9edf0`; tombol Detail `#e5f4f1` + teks `#0c6b53` (plus duplikat `#182433`) |
| Pagination | kotak `#ffffff` stroke `#000000`; teks `#182433`; panah `#465362` |

### 6.6 Kontras terhitung dari HEX metadata

Kontras dihitung dari nilai HEX metadata, **bukan** hasil pengamatan render:

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | teks menu aktif `80:2084` di highlight `80:2072` |
| `#ffffff` / `#f9fafc` | **1.04:1** | teks `No` `81:2276` di luar kartu/header |
| `#ffffff` / `#f1f7f5` | **1.08:1** | teks `No` `81:2276` di atas header bg |
| `#ffffff` / `#0c6b53` | 6.47:1 | tab aktif, teks putih di hijau |
| `#0c6b53` / `#f9fafc` | 6.20:1 | ikon/teks hijau di background root |
| `#0c6b53` / `#ffffff` | 6.47:1 | teks Detail di area putih |
| `#0c6b53` / `#f1f7f5` | 5.97:1 | header tabel |
| `#0c6b53` / `#e5f4f1` | 5.72:1 | teks Detail `142:1933`/`142:1945`/`142:1949` |
| `#647182` / `#ffffff` | 4.97:1 | teks `Semua Jadwal` di kartu |
| `#647182` / `#f9fafc` | 4.76:1 | teks `Semua Jadwal` (bbox mulai di kiri kartu) |
| `#182433` / `#f9fafc` | 15.02:1 | teks utama di root |
| `#182433` / `#ffffff` | 15.68:1 | teks di kartu putih |
| `#182433` / `#e5f4f1` | 13.85:1 | teks di area hijau muda |
| `#465362` / `#ffffff` | 7.85:1 | tab nonaktif |
| `#000000` / `#ffffff` | 21.00:1 | teks/ikon hitam di putih |

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

Semua koordinat adalah koordinat root `1440×1024`; bounding box teks adalah line box metadata, bukan batas glyph.

### 7.1 Anchor utama dan jarak vertikal

| Elemen | Bounds |
|---|---|
| Root | `0..1440 × 0..1024` |
| Sidebar `80:2063` | `-22..358 × -20..1090` |
| Garis topbar `80:2107` | `358..1440 × 115..117` |
| Heading circle `80:2108` | `393..492 × 130..229` |
| Oval `80:2073` | `410..488 × 144..215` |
| Child icon frame `80:2109` | `473..521 × 156..204` |
| Vector `80:2110` | `481..513 × 166..194` |
| Heading text `80:2111` | `524..1081 × 144..215` |
| Tab bar `80:2121` + `80:2122` | `416..944 × 265..322` |
| `Group 32` card `435:159` | `417..1380 × 333..448` |
| `Group 34` card `80:2113` | `417..1378.939 × 462..562` |
| `Group 33` card `81:2240` | `412..1410 × 579..994` |
| `Group 33` bbox tercatat | `336..1455 × 579..1106` |
| Extent turunan `Group 33` | `336..2389 × 579..1153.19` |
| `Group 30` bbox tercatat | `787..1032 × 944..980` |
| Extent turunan `Group 30` | `787..1032.08 × 944..1027.19` |

**Jarak vertikal:** garis topbar bawah `117` → heading atas `130` = **13 px**; heading bawah `229` → tab atas `265` = **36 px**; tab bawah `322` → `Group 32` atas `333` = **11 px**; `Group 32` bawah `448` → `Group 34` atas `462` = **14 px**; `Group 34` bawah `562` → card tabel atas `579` = **17 px**; card tabel bawah `994` → root bawah `1024` = **30 px**.

### 7.2 Sidebar dan topbar

- **Sidebar:**
  - Background `80:2063` keluar root kiri 22, atas 20, bawah 66.
  - Highlight `80:2072` `-9..336 × 614..685` keluar root kiri 9.
  - Teks menu aktif `80:2084` `108..354 × 638..690`: keluar kanan highlight **18 px**, bawah **5 px**; pusat y `664` vs highlight `649.5` (**+14.5 px**). Pusat x teks 231 vs highlight 163.5.
  - Logo: image `80:2071` `108..206 × 109..172`; FRAME `80:2065` `122..191 × 114..183` → overlap **69×58 px**; vector `80:2066` `127.75..185.25 × 119.75..177.25` → overlap image **57.5×52.25 px**, turun **5.25 px** di bawah image.
  - Brand `80:2067` pusat x `197` vs image pusat x `157` → **+40 px**.
  - Akun `80:2068` pusat y `282.5` vs ikon user `80:2064` pusat y `276.5` → **+6 px**.
  - Tujuh teks menu memakai x berbeda: Dashboard `108`, Kelola User `110`, Mata Pelajaran `112`, Kelola kelas `108`, Kelola Jadwal `108`, Laporan `108`, Logout `110`; y=346, 422, 491, 562, 638, 704, 773 dengan langkah 76, 69, 71, 76, 66, 69 px.
- **Topbar:**
  - Pusat y: tanggal `66`, lonceng `58`, user `57`, akun `65.5`, panah `71` → rentang **14 px**.
  - Frame panah `80:2100` `1425..1448 × 48..94`: keluar root kanan **8 px**.
  - Vector `80:2101` absolut `1443.373..1457.046 × 83.439..108.298`: keluar frame kanan **9.046 px**, bawah **14.298 px**; keluar root kanan **17.046 px**.
  - Garis topbar `80:2107` `358..1440 × 115..117` mulai di tepi sidebar.

### 7.3 Heading dan tab

- Parent `80:2108` `393..492 × 130..229`, `clipsContent:true`, r60; oval `80:2073` `410..488 × 144..215`, r99, opacity 0.99.
- Child frame `80:2109` `473..521 × 156..204`: melewati kanan parent **29 px**; overlap dengan oval `80:2073` **15×48 px**.
- Vector `80:2110` `481..513 × 166..194`: melewati kanan parent **21 px**.
- Heading text `80:2111` `524..1081`: jarak **3 px** dari child frame (tidak overlap).
- Tab nonaktif `80:2121` `416..680 × 265..322`; teks `80:2123` `460..664 × 280..309`: margin kiri 44, kanan 16; pusat x `562` vs bg `548` (**+14 px**); pusat y `294.5` vs `293.5` (**+1 px**).
- Tab aktif `80:2122` `680..944 × 265..322`; teks `80:2124` `710..914 × 279..308`: margin 30/30, pusat x `812` = bg `812`.

### 7.4 `Group 32` — ringkasan kelas (`435:158`, `417..1380 × 333..448`, 963×115)

- Card `435:159` identik dengan bounds group.
- Lingkaran ikon `435:161` `425..510 × 346..431` (85×85); vector `435:162` `432.083..502.917 × 353.083..423.917`; frame ruang `435:163` `440..495 × 361..416`; vector `435:164` `450.313..484.688 × 367.876..409.114`.
- Judul `435:160` `519..805 × 339..369` (286×30), berjarak 9 px di kanan lingkaran ikon.
- Baris 1: vector `435:165` `521..534 × 372..386`; teks `435:167` `548..658 × 371..387`; frame kosong `435:172` `657..671 × 372..386` → overlap bbox dengan teks **1×14 px**.
- Baris 2: ikon `435:183` `519..535 × 394..410` + vector `435:184`; teks `435:168` `547..657 × 394..410` (jarak 12 px dari ikon).
- Baris 3: ikon `435:185` `520..537 × 413..430` + vector `435:186`; teks `435:169` `548..658 × 414..430` (jarak 11 px).
- Jarak vertikal teks antarbaris: 23 px lalu 20 px.

### 7.5 `Group 34` — ringkasan periode (`435:207`, `417..1404 × 462..562`, 987×100)

- Card `80:2113` `417..1378.939 × 462..562` (961.939×100). Group melebar ke kanan hingga 1404 karena teks `81:2199` (`Sisa Pertemuan `) berakhir di x=1404 → **25.061 px di luar card**.
- Kotak ikon `80:2130` `448.808..523.989 × 476..547` (75.182×71, r20); frame `80:2132` `458.918..512.915 × 484.501..538.498`; frame `84:2402` `458.918..509.918 × 484.501..535.501` (51×51); vector `84:2403` `465.293..509.918 × 490.876..535.501` (44.625×44.625).
- Teks periode `80:2131` `548..872 × 482..538` (324×56), jarak 24.01 px dari kotak ikon.
- Label: `80:2114` `974.115..1171.708 × 480..496`; `81:2199` `1206.407..1404 × 480..496`; jarak antarlabel 34.7 px.
- Nilai: `80:2116` (`16`) `1030.983..1060.863 × 512..538`; `81:2201` (`8`) `1254.601..1284.48 × 512..538`. Pusat nilai bergeser −26.99 px dan −35.66 px dari pusat labelnya.
- Dua garis hitam: `80:2135` `941.344..1019.344 × 473..474.928`; `81:2203` `1164.961..1242.961 × 473..474.928` (masing-masing 78×1.928, r5). Keduanya 5.072 px di atas label dan tumpang tindih horizontal dengan bbox label masing-masing 45.229 px dan 36.554 px.

### 7.6 `Group 33` — kartu/tabel (`435:206`, bbox tercatat `336..1455 × 579..1106`, 1119×527)

- Card `81:2240` `412..1410 × 579..994` (998×415). Bbox group **tidak memuat seluruh turunan**: extent turunan aktual `336..2389 × 579..1153.19` (melebar 934 px ke kanan dan 47.19 px ke bawah dari bbox group).
- Judul `81:2244` `406..624 × 604..656` → mulai **6 px di kiri card**.
- Header bg `81:2243` `413..1411 × 656..733` (998×77, r10) → bergeser +1 px dari card dan 1 px lebih lebar ke kanan.
- Header tabel (semua bbox 218×52):
  - `81:2276` `No` `336..554 × 679..731` (`#ffffff`)
  - `81:2278` `Tanggal` `421..639 × 679..731`
  - `81:2245` `Hari` `532..750 × 679..731`
  - `81:2246` `Waktu` `639..857 × 679..731`
  - `81:2247` `Mata Pelajaran` `770..988 × 669..721`
  - `81:2248` `Guru Pengajar` `898..1116 × 669..721`
  - `81:2280` `Sub Materi` `1057..1275 × 685..737`
  - `81:2249` `Aksi` `1237..1455 × 685..737`
  - `Aksi` melewati tepi kanan card 45 px, melewati tepi root 15 px, dan melewati bawah header 4 px. Bbox teks header saling overlap horizontal karena lebar seragam 218, tetapi perpotongan glyph tidak dapat disimpulkan dari bbox.
- Baris data: teks baris 1 mulai y≈747–753, baris 2 y≈819–822, baris 3 y≈882–886. Divider `81:2241` `1403..2389 × 799..801`, `81:2242` `1403..2389 × 865..867`, `84:2290` `1403..2389 × 931..933` (masing-masing 986×2, r5). Teks sub materi baris 2 `996:199` `822..867` melewati divider `81:2242` sebesar **2 px** pada bbox.
- Tombol Detail: rect `142:1947` `1316..1390 × 750..784`, `142:1939` `1316..1390 × 814..848`, `142:1941` `1316..1390 × 880..914` (74×34). Teks `142:1949` `1330..1386 × 756..781`, `142:1945` `1330..1386 × 819..844`, serta dua teks duplikat di baris 3: `142:1933` dan `84:2356`, keduanya `1330..1386 × 884..909`.
- Pagination bawah (`Group 33`): 8 rect 35×33 di y=`1071..1104`; x=`764` (duplikat `84:2366` & `84:2368`), `803`, `842`, `881`, `920`, `959`, `998`; celah antarkotak 4 px. Hanya 5 teks: `84:2388` `1` (`807,1075`), `84:2390` `2` (`846,1075`), `84:2396` `3` (`885,1075`), `84:2392` `...` (`924,1071`), `84:2394` `10` (`964,1075`). Rect pertama/duplikat dan rect terakhir kosong.
- Arrow bawah: frame `84:2382` `787..805 × 1106..1142` dan `84:2385` `1005..1023 × 1106..1142` (18×36, `clipsContent:true`); vector `84:2383` & `84:2386` `y=1133.735..1153.19`, melewati kanan frame 7.08 px dan bawah frame 11.19 px. Seluruh pagination bawah berada di bawah batas root `y=1024` (rect mulai 1071; frame 1106–1142; vector sampai 1153.19).

### 7.7 `Group 30` — pagination dalam kartu (`436:122`, bbox tercatat `787..1032 × 944..980`, 245×36)

- Extent turunan aktual `787..1032.08 × 944..1027.19`; kanan arrow/vector 0.08 px di luar group, vector kiri turun sampai 1027.19.
- 6 rect 35×33 di y=`945..978`, x=`787`, `829`, `871`, `913`, `955`, `997`, celah 7 px. Batas bawah kotak 16 px di atas card bottom 994.
- Teks: `436:133` `1` `833..861 × 950..973`, `436:131` `2` `875..903 × 950..973`, `436:129` `...` `917..945 × 945..968`, `436:127` `7` `957..985 × 949..972`. Label terpetakan ke kotak ke-2 sampai ke-5; kotak ke-1 (`x787`) dan ke-6 (`x997`) kosong.
- Arrow kanan `436:124` `1007..1025 × 944..980`, vector `436:125` `1021.379..1032.08 × 971.735..991.19`; arrow kiri `436:135` `812..830 × 980..1016`, vector `436:136` `826.379..837.08 × 1007.735..1027.19`. Kedua vector melewati frame 7.08 px ke kanan dan 11.19 px ke bawah (frame clip true). Frame kiri turun 36 px dari frame kanan dan 22 px di bawah card bottom 994; vector kirinya mencapai 3.19 px di bawah root.
- Rentang vertikal pagination `Group 30` termasuk arrow/vector: **`y=944..1027.19`** (frame kanan 944..980; rect 945..978; frame kiri 980..1016; vector kanan 971.735..991.19; vector kiri 1007.735..1027.19).

### 7.8 Ringkasan elemen keluar root/frame

| Node | Bounds / extents | Overflow |
|---|---|---|
| `80:2063` sidebar | `-22..358 × -20..1090` | kiri 22, atas 20, bawah 66 |
| `80:2072` highlight | `-9..336 × 614..685` | kiri 9 |
| `80:2064` instance ikon user | `27..88 × 249..304` | di dalam root |
| `80:2100` frame panah topbar | `1425..1448 × 48..94` | kanan root 8 |
| `80:2101` vector panah | lokal `(18.373,35.439) 13.673×24.859` dalam frame 23×46 | kanan frame 9.046, bawah 14.298, kanan root 17.046 |
| `81:2249` teks `Aksi` | `1237..1455 × 685..737` | kanan card 45, kanan root 15, bawah header bg 4 |
| `81:2241`, `81:2242`, `84:2290` divider | `1403..2389` | kanan card 979, kanan root 949 |
| `84:2382`/`84:2385` frame arrow bawah | `y=1106..1142` | bawah root 118 |
| `84:2383`/`84:2386` vector arrow bawah | `y=1133.735..1153.19` | bawah frame 11.19, bawah root 129.19 |
| `84:2366`–`84:2380` (8 rect pagination bawah) | `y=1071..1104` | bawah root 80 |
| `436:135` frame arrow kiri | `y=980..1016` | bawah card 994 = 22; masih di dalam root |
| `436:136` vector arrow kiri | `y=1007.735..1027.19` | kanan frame 7.08, bawah frame 11.19, bawah root 3.19 |
| `80:2109` child heading | `473..521 × 156..204` | kanan parent `80:2108` 29 |
| `80:2110` vector heading | `481..513 × 166..194` | kanan parent `80:2108` 21 |
| `435:172` frame user kosong | `657..671 × 372..386` | overlap bbox `435:167` 1×14 |

## 8. Temuan Terkonfirmasi dari Metadata (15 Temuan) (G)

Seluruh overlap/overflow di bawah adalah **geometri bounding box dari metadata**, bukan bukti glyph bertabrakan atau tampilan terpotong. Verifikasi render diperlukan sebelum menyatakan dampak visual. Total temuan metadata **Desktop - 13 = 15** (`T-01`–`T-15`), dengan `T-15` merupakan rujukan silang `T-10` agar penomoran tetap konsisten dan tidak dihitung sebagai isu baru yang terpisah.

| ID | Prioritas | Temuan terkonfirmasi | Bukti Node ID dan angka | Dampak / alasan prioritas |
|---|---|---|---|---|
| **T-01** | P1 | Header `No` berwarna putih di area terang dan berada di kiri card. | `81:2276` `No` `#ffffff`, bbox `336..554 × 679..731`; card `81:2240` mulai x=412, header bg `81:2243` mulai x=413. Teks 76 px di kiri card. Kontras `#ffffff`/`#f9fafc` = **1.04:1** dan `#ffffff`/`#f1f7f5` = **1.08:1**. | Berpotensi tidak terbaca; P1 karena kontras ekstrem dan posisi di luar card. |
| **T-02** | P1 | Teks menu aktif berkontras rendah dan tidak sejajar highlight. | Teks `80:2084` (`Kelola Jadwal`) `108..354 × 638..690` vs highlight `80:2072` `-9..336 × 614..685`: overflow kanan **18 px**, bawah **5 px**, pusat y **+14.5 px**. Kontras `#ffffff` pada `#2dd4c0` = **1.86:1**. | Berpotensi sulit dibaca dan highlight tampak meleset; P1 karena teks aktif utama. |
| **T-03** | P1 | Divider tabel keluar jauh dari card dan root. | `81:2241`, `81:2242`, `84:2290` masing-masing 986×2 di `x=1403..2389`. Card `81:2240` right=1410; root right=1440. Hanya 7 px di dalam card; **979 px** di luar card dan **949 px** di luar root. | Berpotensi terpotong root atau memicu overflow horizontal; P1 karena selisih ekstrem. |
| **T-04** | P1 | Pagination ganda; pagination bawah `Group 33` berada di luar root dan ter-clip, sementara `Group 30` mencakup `y=944..1027.19`. | `Group 33` punya pagination di `y=1071..1104` (rect), frame arrow `y=1106..1142`, vector `y=1133.735..1153.19` → di bawah root `y=1024`. Rect `84:2366` dan `84:2368` identik di `(764,1071)` 35×33; hanya 5 teks untuk 8 rect. `Group 30` pagination berada di `y=944..1027.19` (bbox group tercatat `944..980`; rect `945..978`; frame arrow kanan `944..980`; frame kiri `980..1016`; vector `971.735..1027.19`). | Duplikasi kontrol, elemen di luar root, dan rentang vertikal `Group 30` tidak sesuai bbox group; P1. |
| **T-05** | P1 | Penomoran pagination `Group 30` tidak sesuai kotak dan arrow kiri turun 36 px. | Rect x=`787,829,871,913,955,997` (35×33, y945..978). Teks `436:133` `1` di `833..861` (kotak ke-2 `829..864`), `436:131` `2` di `875..903` (kotak ke-3), `436:129` `...` di `917..945` (kotak ke-4), `436:127` `7` di `957..985` (kotak ke-5); kotak ke-1 dan ke-6 kosong. Frame kanan `436:124` y=944, frame kiri `436:135` y=980 (selisih 36 px). Kedua vector melewati frame 7.08 px kanan dan 11.19 px bawah. | Penomoran tampak salah kotak, arrow kiri tidak sejajar, dan clipping vector; P1. |
| **T-06** | P2 | Header `Aksi` dan `Sub Materi` keluar area header; baseline header terbelah. | `81:2249` `Aksi` `1237..1455 × 685..737`: melewati kanan card `81:2240` (1410) **45 px**, kanan root (1440) **15 px**, bawah header bg `81:2243` (733) **4 px**. `81:2280` `Sub Materi` juga berakhir y=737. Baseline header: `Mata Pelajaran`/`Guru Pengajar` y=669, `No`/`Tanggal`/`Hari`/`Waktu` y=679, `Sub Materi`/`Aksi` y=685. | Header berpotensi tidak sejajar/tampak keluar; P2 karena teks masih dalam root kecuali `Aksi`. |
| **T-07** | P2 | Ikon heading terpotong/overlap oval. | Parent `80:2108` `393..492 × 130..229` `clipsContent:true`; child `80:2109` `473..521` melewati kanan parent **29 px**; vector `80:2110` `481..513` melewati **21 px**. Overlap oval `80:2073` `410..488 × 144..215` sebesar **15×48 px** (frame) dan **7×28 px** (vector). Oval opacity `0.99`; node lain 1. | Berpotensi ikon terpotong/bertumpuk oval; P2 karena clip dan komposisi perlu render. |
| **T-08** | P2 | Arrow topbar keluar frame/root; pusat vertikal topbar bervariasi. | Frame `80:2100` `1425..1448 × 48..94` melewati kanan root **8 px**. Vector `80:2101` absolut `1443.373..1457.046 × 83.439..108.298`: melewati kanan frame **9.046 px**, bawah frame **14.298 px**, kanan root **17.046 px**. Pusat y topbar: tanggal 66, lonceng 58, user 57, akun 65.5, panah 71 (rentang **14 px**). | Berpotensi panah terpotong dan topbar tampak tidak sejajar; P2. |
| **T-09** | P2 | Teks `Detail` ganda di baris 3. | `84:2356` (`#182433`) dan `142:1933` (`#0c6b53`) identik di `1330..1386 × 884..909` (56×25). Baris 1 dan 2 hanya punya satu teks hijau (`142:1949`, `142:1945`); tombol baris 3 `142:1941` `1316..1390 × 880..914`. | Berpotensi teks tampak dobel/warna gelap; P2. |
| **T-10** | P2 | Ketidakkonsistenan geometri kartu ringkasan, tabel, dan garis bantu. | Card `80:2113` Group 34 berukuran **961.939×100** vs `435:159` Group 32 **963×115** vs card tabel `81:2240` **998×415**; tepi kiri `417` vs `417` vs `412`. Judul tabel `81:2244` mulai **6 px** di kiri card; header bg `81:2243` `413..1411` bergeser **+1 px** dari card `412..1410`. Teks `81:2199` berakhir x=1404 → **25.061 px** di luar card `80:2113` (right 1378.939). Dua garis hitam `80:2135` & `81:2203` (78×1.928) berada 5.072 px di atas label dan tumpang tindih bbox label 45.229 px dan 36.554 px. Lihat T-15 untuk rincian bbox Group 34/pusat nilai. | Kartu, label, header, dan garis bantu tampak tidak konsisten; P2. |
| **T-11** | P2 | Ikon user `Group 32` kosong dan overlap teks. | Frame `435:172` `657..671 × 372..386` (14×14) tidak punya child dan fill hidden; bbox-nya overlap **1×14 px** dengan `R1 (Dalam Masjid)` `435:167` `548..658 × 371..387`. | Berpotensi area ikon kosong dan teks menempel; P2. |
| **T-12** | P2 | Atribut tipografi hilang dan literal teks tidak konsisten. | `fontSize` tidak dikembalikan untuk `80:2068`, `80:2099`, `80:2111`; `fontName` hilang pada `80:2131`; `textAlignHorizontal/Vertical` tidak dikembalikan untuk seluruh 66 teks. Dua spasi di `80:2098`; trailing space di `80:2114`/`81:2199`; `Jum”at` di `80:2131`; spasi sebelum newline di `81:2247`/`81:2248`; sub materi sama di tiga baris. | Menghambat verifikasi tipografi dan berpotensi line break/spasi tidak konsisten; P2. |
| **T-13** | P2 | Overflow sidebar, logo beririsan, dan posisi menu tidak seragam. | Background `80:2063` `-22..358 × -20..1090` (keluar root 22/20/66). Image `80:2071` overlap vector logo `80:2066` **57.5×52.25 px**; vector turun **5.25 px**. Tujuh teks menu memakai x **108, 110, 112, 108, 108, 108, 110**; langkah vertikal **76, 69, 71, 76, 66, 69 px**; brand `80:2067` +40 px dari pusat image. | Berpotensi logo ganda, sisi sidebar terpotong, dan menu tampak tidak sejajar; P2. |
| **T-14** | P3 | Properti metadata tidak lazim dan 25 hidden fill putih. | **37 node** memakai koordinat/ukuran pecahan (mis. `80:2113` lebar 961.939, `80:2114` lebar 197.593, `81:2241` tinggi 2); **25 node** hidden fill `#ffffff`; root `strokeWeight:1` tanpa `strokes`; drop shadow `#61b55c80` + opacity 0.5 pada `81:2240`/`435:159`/`80:2113`; opacity `80:2073` 0.99; tidak ada Auto Layout/constraints/reactions/boundVariables. | Risiko perilaku render (hidden fill/kotak putih) dan kebersihan metadata; P3. |
| **T-15** | P3 | **Rujukan silang T-10** — bbox `Group 34` melebar karena teks dan posisi elemen ringkasan periode tidak sejajar. | Bbox `435:207` `417..1404 × 462..562` ditentukan teks `81:2199` (`Sisa Pertemuan `) yang berakhir x=1404 → **25.061 px** di luar card `80:2113` (right 1378.939). Pusat nilai `16` (`80:2116`) dan `8` (`81:2201`) bergeser **−26.99 px** dan **−35.66 px** dari pusat labelnya. Ikon `80:2130` berakhir x=523.989; teks `80:2131` mulai x=548 → gap **24.01 px**. Merupakan rujukan silang dari T-10, bukan isu terpisah; dicatat untuk menjaga penomoran T-01–T-15. | Ketidakkonsistenan geometri gabungan dengan T-10; P3 sebagai rujukan silang. |

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (14 Potensi) (H)

> Seluruh butir di bawah ini adalah potensi berdasarkan metadata/geometri bounding box, **bukan** hasil inspeksi render visual. Bounding box teks adalah line box, bukan batas glyph; overflow geometri tidak otomatis membuktikan teks/glyph terpotong atau bertabrakan.

| ID | Prioritas verifikasi | Potensi masalah visual | Bukti/rujukan | Belum terverifikasi karena |
|---|---|---|---|---|
| **V-01** | P1 | Teks `No` dan teks menu aktif sulit dibaca karena kontras rendah. | T-01, T-02; `No` `#ffffff` pada area `#f9fafc`/`#f1f7f5` = 1.04–1.08:1; menu aktif putih di `#2dd4c0` = 1.86:1. | Posisi glyph dan render aktual belum diperiksa. |
| **V-02** | P2 | Divider `81:2241`/`81:2242`/`84:2290` tampak sebagai garis nyasar di kanan card/root. | T-03; divider `x=1403..2389`, card right=1410, root right=1440; hanya 7 px di dalam card dan 37 px di dalam root. | Render clipping/piksel belum diperiksa. |
| **V-03** | P2 | Pagination bawah `Group 33` tidak tampil karena berada di bawah root atau tampak ganda. | T-04; rect `y=1071..1104`, frame `1106..1142`, vector `1153.19`; root bottom `1024`, `clipsContent:true`; duplikasi dengan `Group 30` (`y=944..1027.19`). | Render clipping aktual belum dilihat; apakah ada render di luar root belum diketahui. |
| **V-04** | P2 | Ikon lingkaran panah di heading terpotong/bertumpuk oval. | T-07; `80:2109` lewat kanan parent `80:2108` 29 px, vector `80:2110` 21 px, overlap oval `80:2073` 15×48 px (frame) / 7×28 px (vector); clip true. | Bentuk asli vector dan clipping render belum diperiksa. |
| **V-05** | P2 | Pagination `Group 30` tampak kosong di dua kotak, angka bergeser, dan panah kiri turun. | T-05; `1` di kotak ke-2, `2` di ke-3, `...` di ke-4, `7` di ke-5, kotak ke-1/6 kosong; `...` y945 vs lainnya 949/950; frame kiri `436:135` y980 vs kanan `436:124` y944; vector clip 7.08/11.19 px. | Posisi glyph dan render clipping belum diperiksa. |
| **V-06** | P2 | `Detail` baris 3 tampak dobel/gelap karena dua teks berbeda warna di koordinat sama. | T-09; `84:2356` `#182433` dan `142:1933` `#0c6b53` sama-sama di `1330..1386 × 884..909`. | Urutan stacking/render warna aktual belum diperiksa. |
| **V-07** | P2 | Header tabel tampak tidak sejajar atau bertabrakan. | T-06; baseline header y=669/679/685; bbox lebar 218 saling overlap horizontal; `Aksi` lewat kanan card 45 px, kanan root 15 px, bawah header 4 px; `Sub Materi` bawah header 4 px. | Alignment glyph aktual tidak tersedia; render belum diperiksa. |
| **V-08** | P2 | Area ikon user `Group 32` berpotensi kosong dan teks di sekitarnya tampak menempel. | T-11; frame `435:172` 14×14 tanpa child dan fill hidden, overlap bbox `435:167` 1×14 px. | Apakah frame kosong disengaja dan render vector di sekitarnya belum diperiksa. |
| **V-09** | P3 | Teks tanpa `fontName`/`fontSize` berpotensi memakai fallback/default rendering atau wrap berubah. | T-12; `80:2131` tanpa `fontName`; `80:2068`/`80:2099`/`80:2111` tanpa `fontSize`; `lineHeight` 28 px; spasi ganda/trailing/`Jum”at`. | Font rendering dan line breaking aktual belum diperiksa. |
| **V-10** | P3 | Elemen di tepi frame terpotong oleh clip root/frame. | T-08, T-13; sidebar keluar kiri 22/atas 20/bawah 66; highlight kiri 9; frame panah topbar kanan 8; vector panah kanan root 17.046/bawah frame 14.298; root `clipsContent:true`. | Render clipping aktual belum dilihat. |
| **V-11** | P3 | Isi gambar `image 6` tidak dapat diverifikasi dan mungkin memengaruhi tampilan logo. | T-13; `80:2071` `98×63` fill `IMAGE`, overlap vector logo `80:2066` 57.5×52.25 px. | Konten piksel `IMAGE` tidak dapat dibaca dari metadata; render belum diperiksa. |
| **V-12** | P2 | Logo berpotensi tampak ganda/bertumpuk. | T-13; image `80:2071` `108..206 × 109..172` overlap frame `80:2065` 69×58 px dan vector `80:2066` 57.5×52.25 px; vector turun 5.25 px di bawah image. | Isi `image 6` dan komposisi logo aktual belum dapat dipastikan tanpa render. |
| **V-13** | P2 | 25 node dengan hidden fill putih berpotensi menjadi kotak putih saat render/ekspor. | T-14; 23 `FRAME` + 2 `INSTANCE` ber-hidden fill `#ffffff` (daftar di §1): `80:2064`, `80:2065`, `80:2069`, `80:2075`, `80:2087`, `80:2089`, `80:2091`, `80:2093`, `80:2095`, `80:2100`, `80:2102`, `80:2103`, `80:2108`, `80:2109`, `84:2382`, `84:2385`, `435:161`, `435:163`, `435:172`, `435:183`, `435:185`, `80:2132`, `84:2402`, `436:124`, `436:135`. | Perilaku renderer terhadap fill `visible:false` belum diuji; belum ada screenshot. |
| **V-14** | P2 | Posisi menu sidebar tidak seragam dan ikon/teks tampak tidak sejajar. | T-13; teks menu x=108/110/112; langkah vertikal 76/69/71/76/66/69 px; highlight vs teks aktif meleset +18 px kanan/+14.5 px pusat y. | Persepsi optis dan posisi glyph aktual perlu render. |

### 9.2 Perlu Konfirmasi Konten (9 Butir) (J)

1. **Identitas kelas:** heading `80:2111` menyebut `Jadwal Kelas Mutawassit A`, sedangkan kartu `435:160` menyebut `MUTAWASSIT B`. Mana yang benar?
2. **Jumlah dan halaman pertemuan:** tab aktif `Daftar Pertemuan (16)`, kartu `Jumlah Pertemuan` = `16`, `Sisa Pertemuan` = `8`, tetapi tabel hanya memuat 3 baris; pagination `Group 30` memuat `1,2,...,7` dan pagination bawah `Group 33` memuat `1,2,3,...,10`. Perlu konfirmasi skema jumlah baris per halaman, total halaman, dan pagination mana yang benar.
3. **Tanggal dan hari:** periode `80:2131` berbunyi `Senin, 6 Okt 2026 - Jum”at, 5 Des 2026` dengan tanda kutip melengkung `”`. Kalender 2026: 6 Okt = Selasa (bukan Senin), 5 Des = Sabtu (bukan Jumat); baris `06 Okt 2026` berlabel `Senin` (aktual Selasa), `13 Okt 2026` berlabel `Selasa` (sesuai), `20 Okt 2026` berlabel `Rabu` (aktual Selasa). Mohon validasi tanggal/hari dan format `6 Okt` vs `06 Okt`.
4. **Isi baris tabel:** ketiga baris memakai sub materi identik `Pengenalan huruf hijaiyah dan Tanda baca`, waktu `14.00 - 16.00`, dan guru `Ustzh. Welly`, dengan mapel berbeda (`Tahsin`, `Tafsir`, `Tahfiz`). Apakah ini data contoh atau perlu diganti?
5. **Nama guru:** kartu `435:169` memakai `Guru : Welly`, tabel memakai `Ustzh. Welly`. Konfirmasi format nama yang diinginkan.
6. **Teks tab dan header:** `Kelola kelas` (`80:2083`) memakai huruf `k` kecil; `Kamis, 15 Oktober  2026` (`80:2098`) memakai dua spasi; label `Jumlah Pertemuan ` (`80:2114`) dan `Sisa Pertemuan ` (`81:2199`) memiliki trailing space; `Mata \nPelajaran` (`81:2247`) dan `Guru \nPengajar` (`81:2248`) memiliki spasi sebelum newline. Konfirmasi copy final.
7. **Teks `Detail` ganda:** apakah teks hitam `84:2356` di baris 3 sengaja ada, atau seharusnya hanya teks hijau `142:1933` seperti baris 1–2?
8. **Elemen yang perlu dipastikan maksudnya:** dua garis hitam `80:2135`/`81:2203`, oval + lingkaran panah pada heading (`80:2073`/`80:2108`–`80:2110`), ikon user kosong `435:172`, pagination ganda (`Group 30` dan `Group 33`), dan divider panjang `81:2241`/`81:2242`/`84:2290` — apakah bagian desain yang disengaja atau sisa editing?
9. **Logo sidebar:** `80:2071` berupa image sedangkan `80:2065`/`80:2066` berupa vector logo; konfirmasi aset logo mana yang final.

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

### 10.1 Kendala pembacaan FigCraft

- **0 node unik gagal diperoleh**: seluruh **162 node** berhasil dibaca dan dihitung.
- `nodes({method:"get",nodeId:"0:1"})` gagal `NOT_FOUND`; daftar frame diambil via `nodes({method:"list", query:"Desktop -", types:["FRAME"], limit:100})` dan page context dari `get_mode`/`get_document_info` (`Page 1` 43 child).
- `get_current_page` tidak dipakai untuk daftar frame karena berisiko `response_too_large`.
- Pembacaan root/turunan dilakukan per kelompok kecil dengan `nodes(method:"get")`; node group besar (`Group 33`) dibaca detail penuh dan diagregasi tanpa timeout pada pembacaan akhir.
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel yang dilakukan.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, anti-aliasing, clipping piksel, posisi glyph, ketebalan shadow, dan hasil blend opacity belum diperiksa.
2. **Text alignment dan glyph**: `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan untuk seluruh **66 TEXT**; batas glyph, font metrics, actual text width, dan line-break aktual tidak tersedia.
3. **Metadata font tidak lengkap**: `80:2131` tanpa `fontName`; `80:2068`, `80:2099`, `80:2111` tanpa `fontSize`.
4. **Prototype/interaksi**: `reactions`, tujuan navigasi, link, keyboard focus, state hover/focus/disabled/loading/error, perilaku tab, tombol, pagination, modal, dan dropdown tidak dikembalikan.
5. **Auto Layout dan constraints**: `layoutMode`, padding, `itemSpacing`, alignment sumbu, responsive constraints/breakpoints tidak dikembalikan untuk node mana pun; tidak dapat disimpulkan secara pasti apakah properti tersebut tidak ada di Figma atau hanya tidak diekspos.
6. **Komponen**: `componentId`/`mainComponent`, nama komponen sumber, overrides, dan properti instance untuk `80:2064`/`80:2102` tidak dikembalikan.
7. **Design token/style**: tidak ada `boundVariables` atau referensi style yang dikembalikan; kepatuhan design system tidak dapat diverifikasi menyeluruh.
8. **Isi aset gambar**: konten/piksel `80:2071` (`image 6`, fill `IMAGE`) tidak dapat dibaca; bentuk logo sebenarnya tidak diketahui.
9. **Batas visual fill tersembunyi**: status 25 hidden fill `#ffffff` diketahui dari metadata, tetapi apakah benar-benar tidak tampil di semua renderer/ekspor belum diuji.
10. **Bbox GROUP**: `435:206` dan `436:122` memiliki bbox group yang tidak memuat seluruh turunan (extent turunan lebih besar); penyebab pasti (group belum di-update/struktur anak di luar bounds) tidak dapat dipastikan dari metadata saja.
11. **Makna data dan status desain**: apakah baris tabel merupakan data contoh/dummy, apakah 16 pertemuan seharusnya tampil, apakah newline/spasi berlebih disengaja, dan apakah susunan/hierarki saat ini masih draft atau final tidak dapat dipastikan.
12. **Halaman/frame lain**: hanya `Desktop - 13` (`80:2062`) yang diaudit; relasi ke frame lain pada `Page 1` maupun page `Wireframe Hitam-Putih` tidak diverifikasi.

---

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **162 node** (1 root + 39 child langsung + 122 internal); **66 node `TEXT`**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **15** (`T-01`–`T-15`; `T-15` adalah rujukan silang `T-10` agar penomoran tetap konsisten).
- **Potensi masalah visual belum diverifikasi**: **14** (`V-01`–`V-14`).
- **Total temuan + potensi visual**: **29**.
- **Perlu konfirmasi konten**: **9 butir** (lihat §9.2, tidak termasuk 14 potensi visual).
- **Total butir audit**: **38** (15 temuan metadata + 14 potensi visual + 9 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan metadata yang terbukti kritis/blocking. |
| **P1** | 5 (`T-01`–`T-05`) | 1 (`V-01`) | 6 | Verifikasi kontras teks `No`/menu aktif, overflow divider, pagination ganda/di luar root, pemetaan label pagination, dan clipping. |
| **P2** | 8 (`T-06`–`T-13`) | 10 (`V-02`–`V-08`, `V-12`–`V-14`) | 18 | Perbaikan header tabel, ikon heading/topbar, Detail ganda, geometri kartu, ikon kosong, tipografi, sidebar/logo, pagination, dan hidden fill. |
| **P3** | 2 (`T-14`, `T-15`) | 3 (`V-09`–`V-11`) | 5 | Kebersihan metadata, rujukan silang geometri T-10, fallback font, clipping tepi, dan aset gambar. |
| **Total** | **15** | **14** | **29** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** — ambil screenshot/ekspor `Desktop - 13` untuk memeriksa keterbacaan `No` dan menu aktif (`T-01`, `T-02`, `V-01`), divider panjang (`T-03`, `V-02`), pagination ganda/di luar root (`T-04`, `V-03`), serta pemetaan label/arrow pagination `Group 30` (`T-05`, `V-05`).
2. **Perbaiki kontrol pagination (P1)** — tentukan satu pagination yang dipakai; jika `Group 30` dipertahankan, pindahkan label ke kotak yang sesuai, sejajarkan arrow kiri/kanan, perbaiki clipping vector; hapus/arsipkan pagination `Group 33` yang berada di luar root dan rect duplikat `84:2366`/`84:2368` (`T-04`, `T-05`, `V-03`, `V-05`).
3. **Rapikan divider dan header tabel (P1/P2)** — perbaiki posisi/lebar divider `81:2241`/`81:2242`/`84:2290`; warna dan posisi `No` `81:2276`; posisi `Aksi` `81:2249`/`Sub Materi` `81:2280` serta baseline header (`T-01`, `T-03`, `T-06`, `V-02`, `V-07`).
4. **Rapikan heading, topbar, dan tab (P2/P3)** — ikon heading `80:2108`/`80:2109`/`80:2110` vs oval `80:2073`; panah topbar `80:2100`/`80:2101`; perataan vertikal topbar; tab aktif/nonaktif (`T-07`, `T-08`, `V-04`, `V-10`).
5. **Rapikan kartu ringkasan dan `Group 32` (P2)** — geometri card/teks/garis (`T-10`, `T-15`), frame ikon kosong `435:172` (`T-11`, `V-08`).
6. **Rapikan Detail ganda dan sidebar/logo (P2)** — hapus/konfirmasi `84:2356` vs `142:1933` (`T-09`, `V-06`); perbaiki posisi menu sidebar, highlight aktif, logo/image overlap (`T-13`, `V-12`, `V-14`).
7. **Cek hidden fill dan metadata tipografi (P2/P3)** — verifikasi perilaku 25 hidden fill `#ffffff` pada renderer target (`T-14`, `V-13`); lengkapi `fontName`/`fontSize` dan alignment 66 teks (`T-12`, `V-09`).
8. **Konfirmasi konten (9 butir)** — selesaikan pertanyaan §9.2 sebelum desain dijadikan acuan final implementasi.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** — seluruh **162 node** (1 root + 39 child langsung + 122 internal) berhasil dibaca; identitas frame, fungsi halaman, hierarki, **66 teks**, warna, properti visual, geometri, dan kontras terhitung telah didokumentasikan. Total temuan metadata **15** (`T-01`–`T-15`, termasuk `T-15` sebagai rujukan silang `T-10`).
- **Audit visual: belum lengkap** — belum ada pemeriksaan screenshot/render, sehingga **14 potensi visual** (`V-01`–`V-14`) serta dampak tampilan dari temuan `T-*` tetap berstatus potensi. Diperlukan verifikasi visual, terutama kelompok P1, sebelum desain dijadikan acuan final penyelarasan website.
- **Konten**: terdapat **9 butir** yang perlu konfirmasi konten (§9.2).
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-13.md`.

