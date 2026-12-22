# Audit Desain Figma — Halaman Kelola Nilai Santri / Daftar Nilai Santri (`Desktop - 16`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 16** (`88:2801`) · Tanggal audit: 2026-12-21.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan dilakukan menggunakan `ping`, `get_mode`, `get_channel`, dan `nodes(method: "get")` per node; laporan disusun dari metadata FigCraft. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **12–14 ms**). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**.

| No | Nama Frame | Node ID | Ukuran | Status sebelum audit Desktop - 16 |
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
| 14 | Desktop - 16 | `88:2801` | 1440×1024 | Belum diaudit (diaudit di dokumen ini) |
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
- Sudah diaudit sebelum dokumen ini: **13** (Desktop - 1–7, 9, 10, 11, 13, 14, 15).
- Belum diaudit sebelum dokumen ini: **19** (Desktop - 16–19, 21–25, 27–36).
- **Desktop - 8: tidak ditemukan.**
- **Desktop - 12: tidak ditemukan.**
- Nomor lain yang juga tidak ditemukan di Page 1: **Desktop - 20** dan **Desktop - 26**.
- Setelah audit Desktop - 16: progres **14 dari 32 frame**; frame berikutnya sesuai urutan Page 1 adalah **Desktop - 17 (`95:140`)**.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **12–14 ms**; traversal paralel sempat timeout lalu dipulihkan dengan pembacaan berurutan/lewat parent |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `88:2801`, nama `Desktop - 16`, tipe `FRAME` |
| Posisi root di page | `(14578,173)` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **20 node** (`#ffffff`, `visible:false`) pada 18 FRAME non-root + 2 INSTANCE |
| Jumlah child langsung | **87 node** |
| Total node unik | **165 node** = 1 root + 87 child langsung + 77 node internal |
| Kedalaman maksimum | Level 3 di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 87; depth 2 = 69; depth 3 = 8 |
| Node gagal diperoleh | **0 node unik** — seluruh 165 node berhasil dibaca; sempat ada timeout sementara `Unable to establish connection to Figma after 10 seconds` dan `get_node_info timed out after 30000ms`, dipulihkan dengan pembacaan berurutan/lewat parent |

Distribusi tipe seluruh 165 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 20 | 1 | 18 | 1 |
| `RECTANGLE` | 37 | 0 | 24 | 13 |
| `VECTOR` | 33 | 0 | 3 | 30 |
| `TEXT` | 71 | 0 | 40 | 31 |
| `INSTANCE` | 2 | 0 | 2 | 0 |
| `GROUP` | 2 | 0 | 0 | 2 |
| **Total** | **165** | **1** | **87** | **77** |

- **0 node** `visible:false`; seluruh node visible true.
- **20 hidden fill** `#ffffff` (`visible:false` pada fill): 18 FRAME + 2 INSTANCE (`88:2803`, `88:2804`, `88:2808`, `88:2814`, `88:2826`, `88:2828`, `88:2830`, `88:2832`, `88:2834`, `88:2839`, `88:2841`, `88:2842`, `94:90`, `95:60`, `95:78`, `95:72`, `88:2910`, `88:2848`, `88:2944`, `95:63`).
- Tidak ada `layoutMode`, padding Auto Layout, `itemSpacing`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.

## 2. Fungsi dan Isi Halaman (A)

Berdasarkan metadata yang ditemukan, `Desktop - 16` adalah halaman admin **Kelola Nilai Santri** yang menampilkan **Daftar Nilai Santri** beserta filter dan pagination. Halaman merupakan frame top-level baru (bukan variasi state/modal dan bukan di dalam frame induk). Halaman menampilkan sidebar navigasi, topbar, heading, kartu filter, tabel nilai 5 baris, dan pagination.

- **Judul halaman**: `Nilai Santri` / `Kelola Nilai Santri TQA Darussalam` (`88:2850`, mixed run dalam satu node teks).
- **Peran pengguna**: admin — akun `Admin` / `wellyzahra@gmail.com` muncul di sidebar (`88:2807`) dan topbar (`88:2838`).
- **Sidebar**:
  - Background `88:2802` hijau `#0c6b53`; instance ikon user `88:2803`; frame logo `88:2804` (0 child, hidden fill); vector `88:2805`; image `88:2810` (`image 6`); brand `TQA Darussalam` (`88:2806`); akun admin `88:2807`; hamburger `88:2808` (+`88:2809`).
  - Highlight `96:681` `#2dd4c0` berada di belakang menu **Laporan** (`88:2824`), bukan menu bernama `Nilai Santri`. Menu lain: Dashboard `88:2813`, Kelola User `88:2820`, Mata Pelajaran `88:2821`, Kelola kelas `88:2822`, Kelola Jadwal `88:2823`, Laporan `88:2824`, Logout `88:2825`; ikon menu `88:2814` (+4 vector `88:2815`–`2818`), `88:2819` (vector langsung root), `88:2826`→`88:2827`, `88:2828`→`88:2829`, `88:2830`→`88:2831`, `88:2832`→`88:2833`, `88:2834`→`88:2835`/`88:2836`.
- **Topbar**: tanggal `Kamis, 15 Oktober  2026` (`88:2837`, dua spasi sebelum `2026`), akun admin `88:2838`, frame panah `88:2839`→vector `88:2840`, instance user `88:2841` (+2 vector), frame lonceng `88:2842`→group `88:2843`→vector `88:2844`/`88:2845`, dan garis pemisah `88:2846` di `x=358..1440`.
- **Heading**: oval `88:2812` (`78×71`, `#e5f4f1`, opacity 0.99), frame panah `88:2848` (48×48) + vector `88:2849` (`#0c6b53` stroke), dan teks heading `88:2850` (`Nilai Santri` / `Kelola Nilai Santri TQA Darussalam`).
- **Filter**: kartu `88:2851` (998×140, radius 10, stroke `#dce2e7`, shadow hijau) berisi label `Kelas`, `Mata Pelajran`, `Tahun`, `Semester`; empat kotak input putih radius 10 (`94:62`, `94:68`, `94:70`, `94:72`) dengan nilai `Mutawassit A`, `Tahsin`, `2026`, `Ganjil`; tiga panah dropdown (`94:90`, `95:60`, `95:78`); ikon kalender `95:72`; tombol hijau `Tampilkan` (`88:2857`, teks `88:2859`, vector putih `94:85`).
- **Tabel nilai**:
  - `Frame 3` (`88:2867`) membungkus kartu tabel `88:2868` (998×535), header strip `88:2871`, judul `Daftar Nilai Santri` (`88:2872`), tombol `Export` (`94:88`, teks `95:81`, ikon `95:63`), header 7 kolom (`No`, `Nama Santri`, `Tahsin`, `Tahfiz`, `Tafsir`, `Status`, `Aksi`), serta baris 1–3.
  - Lima baris data: `1 Welly Zahra 100 100 100 Lulus`; `2 Welly Cantik 0 30 50 Tidak Lulus`; `3 Welly Imoet 100 85 90 Lulus`; `4 Welly Zahra 100 90 80 Lulus`; `5 Welly Zahra 85 90 80 Lulus`. Setiap baris memiliki tombol `Detail`; baris 1 memiliki teks `Detail` liar tambahan `95:97`.
  - Baris 4–5 terpecah: sebagian teks/tombol berada di root, sedangkan latar pill status tetap di `Frame 3`.
- **Pagination**: 7 posisi kotak (`35×33`, radius 2, stroke `#000000`) di `y=964` dengan satu kotak duplikat identik (`88:2908`/`88:2909`), label `1`, `2`, `3`, `...`, `10`, serta dua panah 18×36 (`88:2910`, `88:2944`) yang turun ke bawah root.
- Tidak ditemukan modal, dropdown terbuka, empty state, error state, loading state, atau footer.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `88:2801` memiliki **87 child langsung**: 23 node sidebar, 6 node topbar (termasuk divider), 3 node heading, 20 node filter, dan 35 node tabel/pagination di root (termasuk `Frame 3`).
- **Tidak ada wrapper halaman**; struktur mayoritas datar dan posisi diatur manual. `Frame 3` adalah satu-satunya frame induk tabel, dengan `clipsContent:false`.
- **71 node `TEXT`**: 40 child langsung root + 31 internal (31 di antaranya berada di dalam `Frame 3`).
- **`Frame 3` (`88:2867`)**: 45 child langsung + 2 vector turunan (`95:64`/`95:65` di dalam frame ikon `95:63`) = 47 node turunan; `88:2868` kartu 998×535 berada di lokal `(37,0)` → global `417..1415 × 472..1007`, melewati bawah `Frame 3` (`y=799`) sebanyak **208 px**.
- **2 INSTANCE**: `88:2803` (ikon user sidebar, 2 vector turunan) dan `88:2841` (ikon user topbar, 2 vector turunan).
- **2 GROUP internal**: `88:2843` (isi lonceng topbar, 2 vector) dan `95:73` (isi ikon kalender filter, 4 vector).
- **3 VECTOR langsung root**: `88:2805` (logo), `88:2819` (ikon Kelola User), `94:85` (vector putih pada tombol Tampilkan); 30 VECTOR internal lainnya.
- **20 hidden fill** `#ffffff` pada 18 FRAME + 2 INSTANCE (lihat §1 dan §8 T-05).
- **Rantai terdalam (depth 3)**:
  - `88:2803` → `I88:2803;14:14` / `I88:2803;14:15`
  - `88:2808` → `88:2809`
  - `88:2814` → `88:2815`–`88:2818`
  - `88:2826` → `88:2827`; `88:2828` → `88:2829`; `88:2830` → `88:2831`; `88:2832` → `88:2833`
  - `88:2834` → `88:2835` / `88:2836`
  - `88:2839` → `88:2840`
  - `88:2841` → `I88:2841;14:14` / `I88:2841;14:15`
  - `88:2842` → `88:2843` → `88:2844` / `88:2845`
  - `88:2848` → `88:2849`
  - `94:90` → `94:91`; `95:60` → `95:61`; `95:78` → `95:79`
  - `95:72` → `95:73` → `95:74`–`95:77`
  - `88:2867` → `95:63` → `95:64` / `95:65`
  - `88:2910` → `88:2911`; `88:2944` → `88:2945`
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root | Internal | Total node |
|---|---:|---:|---:|
| Root frame | 1 | 0 | 1 |
| Sidebar (bg, highlight, instance, logo, image, hamburger, 7 ikon, 9 teks) | 23 | 13 | 36 |
| Topbar (tanggal, akun, panah, instance user, lonceng, divider) | 6 | 6 | 12 |
| Heading (oval, frame panah, teks) | 3 | 1 | 4 |
| Filter (kartu, 4 input, 3 panah, kalender, tombol, vector, 9 teks) | 20 | 8 | 28 |
| Tabel & pagination (`Frame 3` + elemen root + turunan) | 35 | 49 | 84 |
| **Total** | **87** | **77** | **165** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 16 (88:2801, FRAME 1440×1024, clipsContent:true, 87 child langsung)
├─ Sidebar (23 child): 88:2802 bg; 96:681 highlight; 88:2803 INSTANCE user (+2 vector);
│  88:2804 FRAME logo (0 child); 88:2805 vector; 88:2810 image 6; 88:2806 brand;
│  88:2807 akun; 88:2808 hamburger (+88:2809); 7 ikon menu; 7 teks menu
├─ Topbar (6 child): 88:2837 tanggal; 88:2838 akun;
│  88:2839 FRAME panah (+88:2840); 88:2841 INSTANCE user (+2 vector);
│  88:2842 FRAME lonceng (88:2843 GROUP → 88:2844/88:2845); 88:2846 divider
├─ Heading (3): 88:2812 oval; 88:2848 FRAME panah (+88:2849 vector); 88:2850 teks
├─ Filter (20): 88:2851 kartu; 4 input; 3 FRAME panah (+3 vector); 95:72 FRAME kalender
│  (95:73 GROUP → 4 vector); 88:2857 tombol; 88:2859 teks; 94:85 vector; 8 teks label/nilai
├─ Frame 3 (88:2867, 45 child langsung + 2 vector turunan = 47 node):
│  88:2868 kartu; 88:2869/88:2870 divider; 88:2871 header strip; 88:2872 judul;
│  94:88 tombol Export; 95:63 FRAME ikon (+95:64/95:65); 95:81 teks Export;
│  7 header teks; baris 1–3 (teks, 5 rect pill, 3 rect tombol Detail);
│  latar pill baris 4–5 (95:129, 95:131)
└─ Tabel/pagination di root (34 node): 3 divider (88:2939–2941); 14 teks baris 4–5;
   2 rect Detail (88:2923/88:2924); 8 rect pagination; 2 FRAME panah pagination
   (88:2910→88:2911, 88:2944→88:2945); 5 label pagination (88:2918–88:2922)
```

## 4. Inventaris Komponen Non-Teks (94 Node) (C)

> Seluruh **71 node `TEXT`** dirinci pada §5. Bagian ini memuat **94 node non-teks** = root 1 + 47 child langsung non-teks + 46 internal. Koordinat child langsung root ditulis dalam koordinat root; koordinat node di dalam `Frame 3` mengikuti koordinat global yang tercatat.

### 4.1 Child Langsung Root Non-Teks — Sidebar (14 node)

| Kelompok | Jumlah | Node ID | Properti / peran |
|---|---:|---|---|
| Background sidebar | 1 | `88:2802` | RECTANGLE `(-22,-20)` 380×1110, fill `#0c6b53`, r5; keluar root 22/20/66 |
| Highlight menu aktif | 1 | `96:681` | RECTANGLE `(-9,685)` 345×71, fill `#2dd4c0`, r5; keluar root kiri 9 |
| Instance ikon user sidebar | 1 | `88:2803` | INSTANCE `qlementine-icons:user-16`, hidden fill `#ffffff`; 2 vector internal |
| Frame logo kosong | 1 | `88:2804` | FRAME `(24,111)` 69×69, hidden fill `#ffffff`, **0 child** |
| Vector logo | 1 | `88:2805` | VECTOR `(117,123)` 57.5×57.5, fill + stroke `#ffffff` |
| Image logo | 1 | `88:2810` | RECTANGLE `(97,109)` 98×63, fill `IMAGE` (`image 6`); isi tidak tersedia |
| Hamburger | 1 | `88:2808` | FRAME, hidden fill `#ffffff`; child `88:2809` VECTOR |
| Ikon Dashboard | 1 | `88:2814` | FRAME, hidden fill `#ffffff`; 4 VECTOR `88:2815`–`88:2818` |
| Ikon Kelola User | 1 | `88:2819` | VECTOR langsung root, ukuran 46×35, fill `#ffffff` |
| Ikon Mata Pelajaran | 1 | `88:2826` | FRAME, hidden fill `#ffffff`; child `88:2827` VECTOR |
| Ikon Kelola kelas | 1 | `88:2828` | FRAME, hidden fill `#ffffff`; child `88:2829` VECTOR |
| Ikon Kelola Jadwal | 1 | `88:2830` | FRAME, hidden fill `#ffffff`; child `88:2831` VECTOR |
| Ikon Laporan | 1 | `88:2832` | FRAME, hidden fill `#ffffff`; child `88:2833` VECTOR |
| Ikon Logout | 1 | `88:2834` | FRAME, hidden fill `#ffffff`; 2 VECTOR `88:2835`/`88:2836` |
| **Total** | **14** | | |

Teks sidebar (`88:2806`, `88:2807`, `88:2813`, `88:2820`–`88:2825`) dirinci di §5.

### 4.2 Child Langsung Root Non-Teks — Topbar dan Heading (6 node)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `88:2839` | Frame panah topbar | FRAME | `(1425,48)` | 23×46 | hidden fill `#ffffff`; `clipsContent:true`; child `88:2840` VECTOR lokal `(18.3731,35.4392)` 13.6734×24.8592 `#465362` |
| `88:2841` | Instance ikon user topbar | INSTANCE | — | — | `qlementine-icons:user-16`, hidden fill `#ffffff`; 2 VECTOR internal |
| `88:2842` | Frame lonceng topbar | FRAME | — | — | hidden fill `#ffffff`; child `88:2843` GROUP → `88:2844`/`88:2845` VECTOR |
| `88:2846` | Garis pemisah topbar | RECTANGLE | `(358,115)` | 1082×2 | fill `#dce2e7`, r0; `x=358..1440` |
| `88:2812` | Oval heading | RECTANGLE | `(410,144)` | 78×71 | fill `#e5f4f1`, r99, opacity **0.99** |
| `88:2848` | Frame panah heading | FRAME | `(473,156)` | 48×48 | hidden fill `#ffffff`; child `88:2849` VECTOR absolut `(481,166)` 32×28, stroke `#0c6b53` sw4 |
| **Total** | | | | | |

Teks topbar `88:2837`/`88:2838` dan teks heading `88:2850` dirinci di §5.

### 4.3 Child Langsung Root Non-Teks — Filter (11 node)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `88:2851` | Kartu filter | RECTANGLE | `(418,241)` | 998×140 | fill `#ffffff`, r10, stroke `#dce2e7` sw1; DROP_SHADOW `#61b55c80` r4 offset `(0,4)` opacity 0.5 |
| `94:62` | Input Kelas | RECTANGLE | `(473,300)` | 262×51 | fill `#ffffff`, r10, stroke `#dce2e7` sw1 |
| `94:68` | Input Mata Pelajaran | RECTANGLE | `(769,300)` | 186×51 | sama dengan `94:62` |
| `94:70` | Input Tahun | RECTANGLE | `(989,300)` | 155×51 | sama dengan `94:62` |
| `94:72` | Input Semester | RECTANGLE | `(1178,300)` | 180×51 | sama dengan `94:62` |
| `94:90` | Frame panah dropdown Kelas | FRAME | `(730,317)` | 23×46 | hidden fill `#ffffff`; `clipsContent:true`; child `94:91` VECTOR (keluar frame kanan 9.0465 / bawah 14.2984) |
| `95:60` | Frame panah dropdown Mapel | FRAME | `(955,316)` | 23×46 | hidden fill `#ffffff`; `clipsContent:true`; child `95:61` VECTOR (keluar frame kanan 9.0465 / bawah 14.2984) |
| `95:78` | Frame panah dropdown Semester | FRAME | `(1351,313)` | 23×46 | hidden fill `#ffffff`; `clipsContent:true`; child `95:79` VECTOR (keluar frame kanan 9.0465 / bawah 14.2984) |
| `95:72` | Frame ikon kalender | FRAME | `(1107,310)` | 30×30 | hidden fill `#ffffff`; child `95:73` GROUP → 4 VECTOR `95:74`–`95:77`; `95:74` opacity **0.2** |
| `88:2857` | Background tombol Tampilkan | RECTANGLE | `(750,397)` | 297×57 | fill `#0c6b53`, r7, stroke `#0c6b53` sw1; 16 px di bawah kartu filter |
| `94:85` | Vector putih tombol Tampilkan | VECTOR | `(817,409)` | 30×34 | fill `#ffffff`, berada di dalam tombol `88:2857` |
| **Total** | **11** | | | | |

Teks filter (`88:2861`, `94:66`, `94:74`, `94:80`, `94:64`, `94:76`, `94:78`, `94:82`, `88:2859`) dirinci di §5.

### 4.4 Child Langsung Root Non-Teks — Tabel dan Pagination (16 node)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `88:2867` | `Frame 3` — container tabel | FRAME | `(380,472)` | 1045×327 | `clipsContent:false`; 45 child langsung + 2 vector turunan; lihat §4.5 |
| `88:2939` | Divider tabel baris 4 | RECTANGLE | `(1408,824)` | 986×2 | fill `#e9edf0`, r5; keluar kartu/root |
| `88:2940` | Divider tabel baris 5 | RECTANGLE | `(1408,890)` | 986×2 | sama dengan `88:2939` |
| `88:2941` | Divider tabel bawah | RECTANGLE | `(1408,956)` | 986×2 | sama dengan `88:2939` |
| `88:2923` | Background tombol Detail baris 4 | RECTANGLE | — | — | berada di root (baris 4 terpecah) |
| `88:2924` | Background tombol Detail baris 5 | RECTANGLE | — | — | berada di root (baris 5 terpecah) |
| `88:2908` | Kotak pagination pertama | RECTANGLE | `(769,964)` | 35×33 | fill `#ffffff`, r2, stroke `#000000` sw1; duplikat identik `88:2909` |
| `88:2909` | Kotak pagination duplikat | RECTANGLE | `(769,964)` | 35×33 | identik dengan `88:2908` |
| — (6 kotak) | 6 kotak pagination lain | RECTANGLE | `x=808/847/886/925/964/1003`, `y=964` | 35×33 | fill `#ffffff`, r2, stroke `#000000` sw1 (total 8 RECTANGLE pagination termasuk duplikat) |
| `88:2910` | Frame panah pagination kiri | FRAME | `(792,999)` | 18×36 | hidden fill `#ffffff`; `clipsContent:true`; child `88:2911` VECTOR; `y=999..1035` |
| `88:2944` | Frame panah pagination kanan | FRAME | `(1010,999)` | 18×36 | hidden fill `#ffffff`; `clipsContent:true`; child `88:2945` VECTOR; `y=999..1035` |
| **Total** | **16** | | | | |

Teks tabel di root (14 teks baris 4–5 + 5 label pagination) dirinci di §5.

### 4.5 Node Internal Non-Teks (46 node)

| Tipe | Jumlah | Node ID / kelompok |
|---|---:|---|
| `FRAME` | 1 | `95:63` — frame ikon tombol Export di dalam `Frame 3`; 2 VECTOR `95:64`/`95:65` |
| `GROUP` | 2 | `88:2843` (isi lonceng topbar; 2 VECTOR `88:2844`/`88:2845`); `95:73` (isi ikon kalender filter; 4 VECTOR `95:74`–`95:77`) |
| `RECTANGLE` | 13 | Di dalam `Frame 3`: kartu `88:2868` (998×535, r10 + shadow `#61b55c80`, global `417..1415 × 472..1007`); divider `88:2869` `y=692`, `88:2870` `y=758`; header strip `88:2871` `(418,472)` 998×77 `#f1f7f5` r10; tombol Export `94:88` `(1146,482)` 245×54 `#e5f4f1` r7 stroke `#0c6b53` sw2; 5 latar pill status `95:91`, `95:93`, `95:125`, `95:129`, `95:131`; 3 latar tombol Detail baris 1–3 |
| `VECTOR` | 30 | Sidebar: `I88:2803;14:14`/`14:15` (2), `88:2809`, `88:2815`–`88:2818` (4), `88:2827`, `88:2829`, `88:2831`, `88:2833`, `88:2835`/`88:2836` (13); Topbar: `88:2840`, `I88:2841;14:14`/`14:15`, `88:2844`/`88:2845` (5); Heading: `88:2849` (1); Filter: `94:91`, `95:61`, `95:79`, `95:74`–`95:77` (4) (7); Tabel/pagination: `95:64`/`95:65`, `88:2911`, `88:2945` (4) |
| **Total** | **46** | |

**Rekap inventaris non-teks**: root 1 + child langsung non-teks 47 + internal non-teks 46 = **94 node**; ditambah 71 `TEXT` = **165 node**.

## 5. Tipografi dan Seluruh Teks (71 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 71 teks

- **Font family**: **Poppins** pada seluruh 71 teks.
- **Weight/style**: **58 SemiBold**, **8 Bold** (judul tabel `88:2872` + 7 header kolom), **5 Medium**.
- **Font size**: 25 (1), 24 (1), 21 (7), 20 (6), 18 (17), 16 (25), 15 (11); **tidak dikembalikan (3)**: `88:2807`, `88:2838`, `88:2850`.
- **Line height**: `AUTO` untuk 62 teks; `PIXELS 28` untuk 9 teks.
- **Letter spacing**: `PERCENT 0` untuk seluruh 71 teks.
- **Text auto resize**: `NONE` untuk 62 teks; `HEIGHT` untuk 9 teks.
- **Text truncation**: `DISABLED`; `maxLines: null` untuk seluruh 71 teks.
- **Alignment**: `textAlignHorizontal` dan `textAlignVertical` tidak dikembalikan untuk seluruh 71 teks.
- **Fill teks**: `#182433` (43), `#0c6b53` (13), `#ffffff` (10), `#096147` (4), `#a51f23` (1); seluruh teks visible, opacity 1.
- **Bounding box** di bawah adalah text box/line box metadata, **bukan** batas glyph aktual.
- Total karakter seluruh teks: **513** (termasuk line break, spasi ganda, dan trailing space).

### 5.2 Seluruh teks (koordinat absolut root)

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 1 | `88:2806` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (73,190); 246×52 | brand sidebar |
| 2 | `88:2807` | `Admin`<br>`wellyzahra@gmail.com` | Poppins; size —; `#ffffff` | (98,251); 218×79 | akun sidebar |
| 3 | `88:2813` | `Dashboard` | SemiBold 21; `#ffffff` | (108,346); 246×52 | menu |
| 4 | `88:2820` | `Kelola User` | SemiBold 21; `#ffffff` | (110,422); 246×52 | menu |
| 5 | `88:2821` | `Mata Pelajaran` | SemiBold 21; `#ffffff` | (112,491); 246×52 | menu |
| 6 | `88:2822` | `Kelola kelas` | SemiBold 21; `#ffffff` | (108,562); 246×52 | menu; lihat J.2 |
| 7 | `88:2823` | `Kelola Jadwal` | SemiBold 21; `#ffffff` | (108,638); 246×52 | menu; box bertemu highlight 5 px |
| 8 | `88:2824` | `Laporan` | SemiBold 21; `#ffffff` | (108,704); 246×52 | menu ter-highlight; lihat T-03, J.6 |
| 9 | `88:2825` | `Logout` | SemiBold 21; `#ffffff` | (110,773); 246×52 | menu |
| 10 | `88:2837` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | dua spasi sebelum `2026`; J.1 |
| 11 | `88:2838` | `Admin`<br>`wellyzahra@gmail.com` | Poppins; size —; `#182433` | (1152,26); 218×79 | akun topbar |
| 12 | `88:2850` | `Nilai Santri`<br>`Kelola Nilai Santri TQA Darussalam` | Poppins; size —; `#182433` | (524,144); 557×71 | heading; mengulang `Nilai Santri`; J.2 |
| 13 | `88:2861` | `Kelas` | Poppins; `#182433` | (477,266); 316×28 | label filter; overlap `94:66` 23 px |
| 14 | `94:66` | `Mata Pelajran` | Poppins; `#182433` | (770,266); 162×28 | typo `Pelajran`; J.2 |
| 15 | `94:74` | `Tahun` | Poppins; `#182433` | (993,266); 162×28 | label filter |
| 16 | `94:80` | `Semester` | Poppins; `#182433` | (1187,266); 162×30 | `textAutoResize:NONE`, tinggi 30 vs label lain 28 |
| 17 | `94:64` | `Mutawassit A` | Poppins; `#182433` | (488,312); 196×28 | nilai filter |
| 18 | `94:76` | `Tahsin` | Poppins; `#182433` | (783,312); 90×28 | nilai filter |
| 19 | `94:78` | `2026` | Poppins; `#182433` | (1006,312); 94×28 | nilai filter |
| 20 | `94:82` | `Ganjil` | Poppins; `#182433` | (1202,311); 94×28 | nilai filter; y311 vs lain y312 |
| 21 | `88:2859` | `Tampilkan` | Poppins; `#ffffff` | (873,412); 100×29 | label tombol hijau `88:2857` |
| 22 | `88:2872` | `Daftar Nilai Santri` | Bold; `#0c6b53` | (426,497); 218×52 | judul tabel; menyentuh strip y549 |
| 23 | `95:81` | `Export` | Poppins; `#182433` | (1253,495); 94×28 | label tombol Export `94:88`; J.2 |
| 24 | `88:2901` | `No` | Bold; `#0c6b53` | (341,572); 218×52 | header; 17 px masuk area sidebar |
| 25 | `88:2902` | `Nama Santri` | Bold; `#0c6b53` | (436,572); 218×52 | header; overlap bbox `No` 123×52 |
| 26 | `88:2873` | `Tahsin` | Bold; `#0c6b53` | (665,572); 218×52 | header |
| 27 | `88:2874` | `Tahfiz` | Bold; `#0c6b53` | (808,572); 218×52 | header; overlap `Tahsin` 75×52 |
| 28 | `88:2875` | `Tafsir` | Bold; `#0c6b53` | (961,572); 218×52 | header; overlap `Tahfiz` 65×52 |
| 29 | `88:2907` | `Status` | Bold; `#0c6b53` | (1102,572); 218×52 | header; overlap `Tafsir` 77×52 |
| 30 | `88:2876` | `Aksi` | Bold; `#0c6b53` | (1246,572); 218×52 | header; lewat kanan root 24 px |
| 31 | `88:2884` | `1` | Poppins; `#182433` | (444,644) | nomor baris 1 |
| 32 | `88:2881` | `Welly Zahra` | Poppins; `#182433` | (487,645); 128×34 | nama baris 1 |
| 33 | `88:2904` | `100` | Poppins; `#182433` | (756,643); 61×34 | skor Tahsin baris 1 |
| 34 | `88:2889` | `100` | Poppins; `#182433` | (903,645); 128×34 | skor Tahfiz baris 1; box lebar 128 |
| 35 | `88:2892` | `100` | Poppins; `#182433` | (1057,645); 128×34 | skor Tafsir baris 1; box lebar 128 |
| 36 | `95:99` | `Lulus` | Poppins; `#096147` | (1197,645); 56×25 | teks pill `95:91`; overlap teks liar `95:97` 44×22 |
| 37 | `95:97` | `Detail` | Poppins; `#182433` | (1185,642); 56×25 | **teks liar** di dalam pill `95:91`; T-10 |
| 38 | `88:2898` | `Detail` | Poppins; `#0c6b53` | (1335,646) | tombol Detail baris 1 |
| 39 | `88:2885` | `2` | Poppins; `#182433` | (444,715) | nomor baris 2 |
| 40 | `95:87` | `Welly Cantik` | Poppins; `#182433` | (487,714) | nama baris 2 |
| 41 | `95:101` | `0` | Poppins; `#182433` | (764,706); 61×34 | skor Tahsin baris 2 |
| 42 | `95:111` | `30` | Poppins; `#182433` | (903,711); 128×34 | skor Tahfiz baris 2 |
| 43 | `95:113` | `50` | Poppins; `#182433` | (1057,710); 128×34 | skor Tafsir baris 2 |
| 44 | `95:95` | `Tidak Lulus` | Poppins; `#a51f23` | (1174,712); 87×25 | teks pill `95:93` |
| 45 | `88:2899` | `Detail` | Poppins; `#0c6b53` | (1335,711) | tombol Detail baris 2 |
| 46 | `88:2886` | `3` | Poppins; `#182433` | (444,778) | nomor baris 3 |
| 47 | `95:85` | `Welly Imoet` | Poppins; `#182433` | (487,777) | nama baris 3 |
| 48 | `95:103` | `100` | Poppins; `#182433` | (761,778); 61×34 | skor Tahsin baris 3 |
| 49 | `95:109` | `85` | Poppins; `#182433` | (906,776); 61×34 | skor Tahfiz baris 3 |
| 50 | `95:115` | `90` | Poppins; `#182433` | (1057,776); 61×34 | skor Tafsir baris 3 |
| 51 | `95:127` | `Lulus` | Poppins; `#096147` | (1197,777) | teks pill `95:125` |
| 52 | `88:2900` | `Detail` | Poppins; `#0c6b53` | (1335,777) | tombol Detail baris 3 |
| 53 | `88:2937` | `4` | Poppins; `#182433` | (444,846) | nomor baris 4 (root) |
| 54 | `95:83` | `Welly Zahra` | Poppins; `#182433` | (487,843); 128×34 | nama baris 4 (root) |
| 55 | `95:105` | `100` | Poppins; `#182433` | (761,846); 61×34 | skor Tahsin baris 4 |
| 56 | `95:117` | `90` | Poppins; `#182433` | (904,846); 61×34 | skor Tahfiz baris 4 |
| 57 | `95:123` | `80` | Poppins; `#182433` | (1057,842); 61×34 | skor Tafsir baris 4 |
| 58 | `95:133` | `Lulus` | Poppins; `#096147` | (1197,843) | teks status baris 4 (root) untuk pill `95:129` di `Frame 3` |
| 59 | `88:2942` | `Detail` | Poppins; `#0c6b53` | (1335,846) | tombol Detail baris 4 (root) |
| 60 | `88:2938` | `5` | Poppins; `#182433` | (444,911) | nomor baris 5 (root) |
| 61 | `95:89` | `Welly Zahra` | Poppins; `#182433` | (486,912) | nama baris 5 (root); x486 vs x487 |
| 62 | `95:107` | `85` | Poppins; `#182433` | (761,911); 61×34 | skor Tahsin baris 5 |
| 63 | `95:119` | `90` | Poppins; `#182433` | (906,911); 61×34 | skor Tahfiz baris 5 |
| 64 | `95:121` | `80` | Poppins; `#182433` | (1057,911); 61×34 | skor Tafsir baris 5 |
| 65 | `95:135` | `Lulus` | Poppins; `#096147` | (1199,909) | teks status baris 5 (root) untuk pill `95:131` di `Frame 3` |
| 66 | `88:2943` | `Detail` | Poppins; `#0c6b53` | (1335,913) | tombol Detail baris 5 (root) |
| 67 | `88:2918` | `1` | Poppins; `#182433` | (812,968) | label pagination |
| 68 | `88:2919` | `2` | Poppins; `#182433` | (851,968) | label pagination |
| 69 | `88:2920` | `3` | Poppins; `#182433` | (890,968) | label pagination |
| 70 | `88:2921` | `...` | Poppins; `#182433` | (929,964) | label pagination; y964 (4 px lebih naik) |
| 71 | `88:2922` | `10` | Poppins; `#182433` | (969,968) | label pagination; J.5 |

### 5.3 Catatan tipografi dan copy (fakta metadata)

- Delapan teks **Bold**: judul tabel `88:2872` dan tujuh header kolom `88:2901`, `88:2902`, `88:2873`–`88:2876`, `88:2907`; seluruhnya `#0c6b53`.
- Seluruh teks sidebar (9 node) memakai `#ffffff`; brand `SemiBold 25`, 7 label menu `SemiBold 21`.
- 62 teks memakai `lineHeight AUTO` dan `textAutoResize NONE`; 9 teks memakai `lineHeight PIXELS 28` dan `textAutoResize HEIGHT`.
- Anomali copy:
  - `88:2837`: `Kamis, 15 Oktober  2026` — dua spasi sebelum `2026` (J.1).
  - `94:66`: `Mata Pelajran` — typo, seharusnya `Mata Pelajaran`; berbeda dari menu sidebar `88:2821` yang sudah `Mata Pelajaran` (J.2).
  - `88:2822`: `Kelola kelas` — huruf `k` kecil (J.2).
  - `88:2825` / `95:81`: `Logout` / `Export` — istilah Inggris di antara label Indonesia (J.2).
  - `88:2850`: heading `Nilai Santri` / `Kelola Nilai Santri TQA Darussalam` mengulang `Nilai Santri` (J.2).
  - `95:97`: `Detail` liar di dalam pill status baris 1 (T-10, V-10).
  - Data dummy: `Welly Zahra` muncul tiga kali (baris 1, 4, 5) dengan skor berbeda; `Welly Cantik`, `Welly Imoet` (J.3).
- Karena seluruh `textAlign*` tidak dikembalikan, kecukupan ruang dan posisi glyph aktual belum dapat dipastikan tanpa render.

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Penggunaan utama |
|---|---|
| `#f9fafc` | background root |
| `#0c6b53` | sidebar `88:2802`, tombol Tampilkan `88:2857`, stroke tombol Export `94:88`, stroke vector heading `88:2849`, judul tabel `88:2872`, 7 header kolom, 5 teks Detail |
| `#2dd4c0` | highlight menu `Laporan` `96:681` |
| `#e5f4f1` | oval heading `88:2812`, fill tombol Export `94:88` |
| `#ffffff` **visible** | kartu filter `88:2851`, 4 input, kartu tabel `88:2868`, teks sidebar/tombol Tampilkan, logo vector `88:2805`, vector putih tombol `94:85`, isi pill/ikon (header strip `88:2871` memakai `#f1f7f5`) |
| `#ffffff` **hidden** | **20 node** hidden fill pada 18 FRAME + 2 INSTANCE (lihat §1, §8 T-05) |
| `#182433` | teks utama topbar, heading, filter, data tabel, Export, teks liar `95:97`, label pagination |
| `#dce2e7` | stroke kartu filter/input, divider topbar `88:2846` |
| `#e9edf0` | 5 divider tabel (`88:2869`, `88:2870`, `88:2939`–`88:2941`) |
| `#f1f7f5` | header strip tabel `88:2871` |
| `#e6f8ec` | latar pill status `Lulus` (`95:91`, `95:125`, `95:129`, `95:131`) |
| `#096147` | teks `Lulus` (`95:99`, `95:127`, `95:133`, `95:135`) |
| `#fee2e2` | latar pill status `Tidak Lulus` `95:93` |
| `#a51f23` | teks `Tidak Lulus` `95:95` |
| `#465362` | panah topbar `88:2840`, panah dropdown `94:91`/`95:61`/`95:79`, stroke lonceng `88:2844`/`88:2845` |
| `#000000` | stroke 8 kotak pagination |
| `IMAGE` | `88:2810` (`image 6`); isi tidak tersedia |
| `#61b55c80` | warna `DROP_SHADOW` (opacity `0.5`) |

Catatan:
- Palet utama frame ini: `#f9fafc`, `#0c6b53`, `#2dd4c0`, `#ffffff`, `#182433`, `#dce2e7`, `#e5f4f1`, `#e9edf0`, `#f1f7f5`, `#e6f8ec`, `#096147`, `#fee2e2`, `#a51f23`, `#465362`.
- **20 hidden fill** seluruhnya `#ffffff`; ini status properti fill, bukan node `visible:false`.
- Tidak ada node `visible:false`; seluruh node visible true.
- Isi/hash `IMAGE` `88:2810` tidak tersedia.

### 6.2 Stroke, radius, shadow, dan effects

- **23 node ber-stroke**. Yang tercatat:
  - 8 kotak pagination: stroke `#000000` sw1, radius 2.
  - Kartu filter `88:2851` dan 4 input `94:62`/`94:68`/`94:70`/`94:72`: stroke `#dce2e7` sw1, radius 10.
  - Tombol Tampilkan `88:2857`: fill + stroke `#0c6b53` sw1, radius 7.
  - Tombol Export `94:88`: fill `#e5f4f1`, stroke `#0c6b53` sw2, radius 7.
  - Vector panah heading `88:2849`: stroke `#0c6b53` sw4, tanpa fill (32×28).
  - Vector logo `88:2805`: fill + stroke `#ffffff`, radius 0.
  - Detail bobot stroke node lain tidak dirinci dalam ringkasan; jumlah total node ber-stroke **23**.
- **Radius**: `2` pada 8 kotak pagination; `5` pada 7 node (sidebar `88:2802`, highlight `96:681`, 5 divider `88:2869`/`88:2870`/`88:2939`–`88:2941`); `7` pada 12 node, antara lain tombol Tampilkan `88:2857`, tombol Export `94:88`, 3 latar tombol Detail baris 1–3, dan detail bg baris 4–5 `88:2923`/`88:2924`; `10` pada 7 node (kartu filter, 4 input, kartu tabel `88:2868`, header strip `88:2871`); `99` pada oval `88:2812`; `0` pada root, frame, vector, image, dan node lain.
- **Shadow**: `DROP_SHADOW`, radius `4`, warna `#61b55c80`, opacity `0.5`, offset `(0,4)` pada **2 node**: kartu filter `88:2851` dan kartu tabel `88:2868`.
- **Opacity non-1**: oval `88:2812` = **0.99**; vector kalender `95:74` = **0.2**.
- **Effects lain**: tidak ada `BACKGROUND_BLUR` pada frame ini.
- Root `88:2801` memiliki `strokeWeight:1` tanpa `strokes`; `strokeAlign`, node-level `opacity`/`blendMode` tidak dikembalikan kecuali data di atas.
- Tidak ada `layoutMode`/Auto Layout, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

Kontras dihitung dari nilai HEX metadata, **bukan** hasil pengamatan render:

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | teks `Laporan` `88:2824` di highlight `96:681` — **gagal** ambang 3:1/4.5:1 |
| `#ffffff` / `#0c6b53` | **6.47:1** | teks sidebar dan tombol Tampilkan |
| `#0c6b53` / `#e5f4f1` | **5.72:1** | teks/ikon hijau pada permukaan mint (tombol Export) |
| `#0c6b53` / `#f1f7f5` | **5.97:1** | judul/header tabel di atas header strip |
| `#096147` / `#e6f8ec` | **6.76:1** | teks `Lulus` di pill hijau |
| `#a51f23` / `#fee2e2` | **6.10:1** | teks `Tidak Lulus` di pill merah muda |
| `#182433` / `#ffffff` | **15.68:1** | teks utama di atas putih |
| `#182433` / `#f9fafc` | **15.02:1** | teks utama di root |
| `#465362` / `#ffffff` | **7.85:1** | vektor/ikon abu di area putih |
| `#465362` / `#f9fafc` | **7.52:1** | panah di area root |

Hanya pasangan **putih di atas highlight `#2dd4c0`** yang gagal ambang kontras; pasangan teks utama, pill status, header tabel, tombol, dan panah memenuhi ambang AA berdasarkan HEX metadata. Border kartu/divider bersifat dekoratif.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

Semua koordinat adalah koordinat root `1440×1024`; bounding box teks adalah line box metadata, bukan batas glyph.

### 7.1 Anchor utama dan jarak

| Elemen | Bounds |
|---|---|
| Root | `0..1440 × 0..1024` |
| Sidebar `88:2802` | `-22..358 × -20..1090` |
| Highlight `96:681` | `-9..336 × 685..756` |
| Frame logo `88:2804` | `24..93 × 111..180` |
| Image logo `88:2810` | `97..195 × 109..172` |
| Vector logo `88:2805` | `117..174.5 × 123..180.5` |
| Tanggal `88:2837` | `393..690 × 47..85` |
| Profil topbar `88:2838` | `1152..1370 × 26..105` |
| Arrow topbar frame `88:2839` | `1425..1448 × 48..94` |
| Arrow topbar vector `88:2840` | `1443.3731..1457.0465 × 83.4392..108.2984` |
| Divider topbar `88:2846` | `358..1440 × 115..117` |
| Oval heading `88:2812` | `410..488 × 144..215` |
| Frame panah heading `88:2848` | `473..521 × 156..204` |
| Vector panah heading `88:2849` | `481..513 × 166..194` |
| Heading text `88:2850` | `524..1081 × 144..215` |
| Kartu filter `88:2851` | `418..1416 × 241..381` |
| Input 1–4 | `473..735`, `769..955`, `989..1144`, `1178..1358` × `300..351` |
| Tombol Tampilkan `88:2857` | `750..1047 × 397..454` |
| `Frame 3` `88:2867` | `380..1425 × 472..799` |
| Kartu tabel `88:2868` | `417..1415 × 472..1007` |
| Header strip `88:2871` | `418..1416 × 472..549` |
| Judul tabel `88:2872` | `426..644 × 497..549` |
| Tombol Export `94:88` | `1146..1391 × 482..536` |
| Divider tabel `88:2869`/`88:2870`/`88:2939`–`88:2941` | `1408..2394 × {692,758,824,890,956}..+2` |
| Kotak pagination | `769..1038 × 964..997` |
| Arrow pagination kiri `88:2910` | `792..810 × 999..1035` |
| Vector kiri `88:2911` | `806.3789..817.0798 × 1026.735..1046.19` |
| Arrow pagination kanan `88:2944` | `1010..1028 × 999..1035` |
| Vector kanan `88:2945` | `1024.3789..1035.0798 × 1026.735..1046.19` |

### 7.2 Sidebar dan topbar

- **Sidebar**:
  - Background `88:2802` keluar root kiri **22 px**, atas **20 px**, bawah **66 px**.
  - Highlight `96:681` keluar root kiri **9 px**.
  - Label aktif `Laporan` `88:2824` (`108..354 × 704..756`) melewati kanan highlight (`336`) **18 px**; pusat y label **730** vs pusat highlight **720.5** (**+9.5 px**). Kotak label `Kelola Jadwal` `88:2823` berakhir di `y=690`, sedangkan highlight mulai `y=685` → overlap vertikal **5 px**.
  - Label menu memakai x `108/110/112`; pitch vertikal `76/69/71/76/66/69 px`. Pusat x ikon `57–65.5` (rentang **8.5 px**); ukuran ikon **29–46 px**; satu ikon berupa vector bebas `88:2819` (46×35).
  - **Area logo**: frame `88:2804` `(24,111)` 69×69, **0 child**, hidden fill, berjarak **4 px** dari image `88:2810` `(97,109)` 98×63 (`x=97`). Vector `88:2805` `(117,123)` 57.5×57.5 overlap image **57.5×49 px** dan turun **8.5 px** di bawah image (`y=180.5` vs `172`). Ini **bukan** pola frame logo overlap image 69×57 (objek/ukuran berbeda); lihat T-07.
- **Topbar**:
  - Pusat y: tanggal `66`, lonceng `58`, user `57`, akun `65.5`, panah `71` → rentang **14 px**.
  - Frame panah `88:2839` keluar root kanan **8 px**; vector `88:2840` keluar frame kanan **9.0465 px** dan bawah **14.2984 px**, keluar root kanan **17.0465 px**; seluruh bbox vector di `x>1440`.
  - Divider `88:2846` mulai tepat di tepi sidebar `x=358` dan berakhir di root `x=1440`.

### 7.3 Heading dan filter

- **Heading**: oval `88:2812` `410..488 × 144..215` (78×71, r99, opacity 0.99). Frame panah `88:2848` `473..521 × 156..204` overlap oval **15×48 px**; vector `88:2849` `481..513 × 166..194` hanya **7 px** berada di dalam oval secara horizontal dan menonjol **25 px** ke kanan oval. Frame berakhir `x=521`, berjarak **3 px** dari heading `88:2850` mulai `x=524`.
- **Filter**:
  - Label `88:2861` `Kelas` (`477..793 × 266..294`, 316×28) overlap label `94:66` `Mata Pelajran` (`770..932 × 266..294`) sebesar **23×28 px**.
  - Offset kiri label terhadap kotak: `+4`, `+1`, `+4`, `+9 px`. Lebar kotak `262/186/155/180 px`; gap antarkotak `34/34/34 px`.
  - Offset nilai terhadap kotak: `+15`, `+14`, `+17`, `+24 px`. `Ganjil` `94:82` di `y=311` vs nilai lain `y=312`; label `Semester` `94:80` tinggi 30 (`textAutoResize:NONE`) vs label lain 28.
  - Panah dropdown:
    - `94:90` `(730,317)` keluar kotak 1 (`473..735 × 300..351`) **18 px** kanan / **12 px** bawah; vector `94:91` keluar kotak **27.05 px** kanan / **26.3 px** bawah dan keluar frame **9.0465/14.2984 px**.
    - `95:60` `(955,316)` keluar kotak 2 (`769..955 × 300..351`) **23 px** kanan / **11 px** bawah; vector `95:61` keluar kotak **32.05 px** kanan / **25.3 px** bawah dan keluar frame **9.0465/14.2984 px**.
    - `95:78` `(1351,313)` keluar kotak 4 (`1178..1358 × 300..351`) **16 px** kanan / **8 px** bawah; vector `95:79` keluar kotak **25.05 px** kanan / **22.3 px** bawah dan keluar frame **9.0465/14.2984 px**.
    - Kalender `95:72` `(1107,310)` 30×30 berada di dalam kotak 3 (`989..1144 × 300..351`), margin kanan **7 px**, atas **10 px**, bawah **11 px**.
  - Tombol `88:2857` `750..1047 × 397..454` berada **16 px** di bawah kartu filter (`y=381`). Teks `Tampilkan` `88:2859` `873..973` pusat `923` = **+24.5 px** dari pusat tombol `898.5`; vector putih `94:85` `817..847` + teks (`817..973`) pusat `895` = **−3.5 px** dari pusat tombol.

### 7.4 Tabel dan pagination

- `Frame 3` `88:2867` `380..1425 × 472..799` (`clipsContent:false`) membungkus kartu `88:2868` `417..1415 × 472..1007` → kartu melewati bawah Frame 3 **208 px**. Kartu masih di dalam root (`y=1007 < 1024`).
- Header strip `88:2871` `418..1416 × 472..549` bergeser **+1 px** dari kartu di kiri (dan +1 px di kanan); judul `88:2872` berakhir `y=549`, tepat menyentuh bawah strip.
- Tujuh header kolom masing-masing `218×52` di `y=572..624`:
  - `No` `88:2901` `341..559`: **39 px** kiri `Frame 3`, **76 px** kiri kartu, dan **17 px** masuk ke area sidebar (`x<=358`).
  - `Nama Santri` `88:2902` `436..654`; `Tahsin` `88:2873` `665..883`; `Tahfiz` `88:2874` `808..1026`; `Tafsir` `88:2875` `961..1179`; `Status` `88:2907` `1102..1320`; `Aksi` `88:2876` `1246..1464` (**39 px** kanan Frame 3, **24 px** kanan root).
  - Overlap bbox: `No`/`Nama Santri` **123×52**; `Tahsin`/`Tahfiz` **75×52**; `Tahfiz`/`Tafsir` **65×52**; `Tafsir`/`Status` **77×52**; `Status`/`Aksi` **74×52**.
- Lima divider tabel (`88:2869`, `88:2870`, `88:2939`, `88:2940`, `88:2941`) masing-masing 986×2 di `x=1408..2394`, `r5`; melewati kanan kartu `1415` sejauh **979 px**, kanan `Frame 3` `1425` sejauh **969 px**, dan kanan root `1440` sejauh **954 px**. Hanya **32 px** (dari 986 px) yang berada di dalam root.
- Baris 1–3 berada di dalam `Frame 3`; baris 4–5 teks dan tombol Detail berada di root, sedangkan latar pill `95:129`/`95:131` tetap di `Frame 3` (teks `95:133`/`95:135` di root). Tombol Detail baris 4/5 memakai latar `88:2923`/`88:2924`.
- Baris 1: `95:97` `Detail` (`1185..1241 × 642..667`, `#182433`) overlap `95:99` `Lulus` (`1197..1253 × 645..670`, `#096147`) sebesar **44×22 px (968 px²)** di dalam pill `95:91` (`1160..1275 × 634..676`).
- Inkonsistensi baris:
  - Nama: x `487` untuk baris 1–4, `486` untuk baris 5; y `645/714/777/843/912`.
  - Skor kolom pertama: x `756/764/761/761/761` (rentang **8 px**); lebar text box skor **61 px** vs **128 px** pada beberapa sel.
  - Pill status: y `634/704/769/836/901`; gap vertikal `70/65/67/65 px`; teks `Lulus` bergeser kanan **+7.5 px** (baris 1/3/4) dan **+8.5 px** (baris 5) dari pusat pill dibanding `Tidak Lulus` yang terpusat.
- **Pagination**:
  - 7 posisi kotak `35×33` di `x=769/808/847/886/925/964/1003`, `y=964`, r2 stroke `#000000`; terdapat **8 RECTANGLE** karena `88:2908` dan `88:2909` duplikat identik di `(769,964)`.
  - Label `1/2/3/.../10` berada di `x=812/851/890/929/969`; `...` `88:2921` di `y=964` sedangkan label lain `y=968` (**4 px** lebih naik). Kotak pertama (`769..804`) dan kotak terakhir (`1003..1038`) tidak berisi label.
  - Panah kiri `88:2910` `(792,999,18×36)` dan kanan `88:2944` `(1010,999,18×36)` berakhir di `y=1035`, keluar root **11 px**; vector `88:2911`/`88:2945` berada di `y=1026.735..1046.19`, **seluruhnya di bawah root** (maks **22.19 px** keluar) dan keluar frame kanan **7.08 px** / bawah **11.19 px**.

### 7.5 Overlap, overflow, dan clipping

| Node | Fakta geometri |
|---|---|
| `88:2802`, `96:681` | Sidebar keluar root 22/20/66; highlight keluar kiri 9; root clip `true` |
| `88:2824` vs `96:681` | Label lewat kanan highlight 18 px; pusat y +9.5 px; highlight mulai 5 px di dalam box Kelola Jadwal |
| `88:2823` vs `96:681` | Box label Kelola Jadwal (`y638..690`) overlap highlight (`y685..756`) 5 px |
| `88:2839`, `88:2840` | Frame panah keluar root 8 px; vector keluar frame 9.0465/14.2984 px dan root 17.0465 px |
| `88:2804`, `88:2805`, `88:2810` | Frame kosong 4 px kiri image; vector overlap image 57.5×49 px dan turun 8.5 px |
| `94:90`/`94:91`, `95:60`/`95:61`, `95:78`/`95:79` | Frame panah keluar kotak 18/12, 23/11, 16/8 px; vector keluar kotak 27.05/26.3, 32.05/25.3, 25.05/22.3 px |
| `88:2861` vs `94:66` | Label `Kelas` overlap `Mata Pelajran` 23×28 px |
| `88:2857` vs `88:2851` | Tombol Tampilkan 16 px di bawah kartu filter; teks +24.5 px dari pusat tombol |
| `88:2848`/`88:2849` vs `88:2812` | Frame panah overlap oval 15×48 px; vector menonjol 25 px ke kanan oval |
| `88:2868` vs `88:2867` | Kartu 535 px melewati bawah `Frame 3` 327 px sebesar 208 px |
| `88:2869`, `88:2870`, `88:2939`–`88:2941` | Divider keluar kartu 979 px, `Frame 3` 969 px, root 954 px |
| Header `88:2901`–`88:2907`, `88:2876` | `No` masuk area sidebar 17 px; `Aksi` keluar root 24 px; 5 pasang bbox overlap 65–123×52 px |
| `95:97` vs `95:99` | Overlap 44×22 px di dalam pill `95:91` |
| `88:2908`, `88:2909` | Dua kotak pagination identik di koordinat sama |
| `88:2910`/`88:2911`, `88:2944`/`88:2945` | Frame keluar root 11 px bawah; vector seluruhnya di bawah root (maks 22.19 px) dan keluar frame 7.08/11.19 px |

Overlap/overflow di atas adalah **geometri bounding box dan clipping metadata**, bukan bukti glyph atau aset sudah tampak bertabrakan/terpotong. Verifikasi render tetap diperlukan.

### 7.6 Alignment yang relatif baik

- Oval heading `88:2812` (`x=410`) dan kartu filter `88:2851` (`x=418`) berada dalam selisih inset kiri **8 px**.
- Divider topbar `88:2846` rata dengan tepi sidebar (`358`) dan tepi kanan root (`1440`).
- Kartu filter `88:2851` dan kartu tabel `88:2868` sama-sama lebar 998 px (x418 vs x417), dengan inset internal yang konsisten di beberapa sisi.
- Tombol Tampilkan `88:2857` bertinggi **57 px** dan tombol Export `94:88` bertinggi **54 px**; keduanya memakai radius `7`.
- Tujuh kotak pagination berukuran sama `35×33`, jarak horizontal teratur `39 px` di antara 7 posisi.
- Root `clipsContent:true`; `Frame 3` `clipsContent:false`; frame panah topbar, dropdown, dan pagination yang tercatat memakai `clipsContent:true` (perilaku clipping 18 FRAME/2 INSTANCE lain tidak dirinci).

## 8. Temuan Terkonfirmasi dari Metadata (18 Temuan) (G)

Seluruh overlap/overflow di bawah adalah **geometri bounding box dari metadata**, bukan bukti glyph bertabrakan atau tampilan terpotong. Verifikasi render diperlukan sebelum menyatakan dampak visual. Total temuan metadata **Desktop - 16 = 18** (`T-01`–`T-18`); setiap temuan memiliki padanan potensi visual `V-01`–`V-18` di §9.1.

- `T-01`, `T-02`, `T-03`, `T-04`, `T-05`, `T-06`: **pola sistemik** yang sudah tercatat di `point.md` (panah topbar, sidebar/highlight keluar root, highlight 1.86:1, ikon sidebar, hidden fill, topbar vertikal) — dikonfirmasi ada pada frame ini dengan angka berikut.
- `T-08` dan `T-12`: **pola sistemik baru** di `point.md` — divider tabel keluar kartu dan pagination dengan kotak duplikat/kosong.
- `T-07`: temuan khusus **area logo** yang **berbeda** dari pola “frame logo overlap image 69×57”; objek overlap di sini adalah vector `88:2805` dengan image `88:2810` (57.5×49 px).
- `T-09`–`T-11`, `T-13`–`T-18`: temuan khusus frame `Desktop - 16`.

| ID | Prioritas | Temuan terkonfirmasi | Bukti Node ID dan angka | Dampak / alasan prioritas |
|---|---|---|---|---|
| **T-01** | **P2** | Panah topbar keluar dari frame dan root, sehingga ter-clip. *(pola sistemik; vector overshoot identik)* | Frame `88:2839` `1425..1448 × 48..94`, `clipsContent:true`; vector `88:2840` lokal `(18.3731,35.4392)` 13.6734×24.8592, absolut `1443.3731..1457.0465 × 83.4392..108.2984`. Keluar frame **9.0465 px** kanan dan **14.2984 px** bawah; keluar root **17.0465 px** kanan. Seluruh bbox vector berada di kanan `x=1440`. | Arrow berpotensi tidak terlihat/terpotong; P2 karena offset overflow kecil namun mengenai clipping ganda. |
| **T-02** | **P2** | Sidebar dan highlight keluar dari root. *(pola sistemik)* | Background `88:2802` `-22..358 × -20..1090` → keluar kiri **22 px**, atas **20 px**, bawah **66 px**. Highlight `96:681` `-9..336 × 685..756` → keluar kiri **9 px**. Root `clipsContent:true`. | Tepi sidebar/highlight ter-clip; P2 karena area yang keluar adalah bleed dekoratif dan belum tentu mengurangi informasi. |
| **T-03** | **P1** | Menu aktif `Laporan` memakai putih di atas highlight teal dan tidak sejajar highlight. *(pola sistemik)* | Highlight `96:681` fill `#2dd4c0`, bbox `-9..336 × 685..756`; label `88:2824` fill `#ffffff`, bbox `108..354 × 704..756`; ikon `88:2833` putih di dalam `88:2832`. Kontras putih/`#2dd4c0` = **1.86:1**; highlight/sidebar = **3.48:1**. Label lewat kanan highlight **18 px**, pusat y **+9.5 px** (`730` vs `720.5`); highlight atas `685` menimpa box `Kelola Jadwal` `88:2823` (`638..690`) **5 px**. | Teks/ikon aktif berpotensi sulit dibaca; gagal ambang kontras 3:1/4.5:1; P1 karena menu aktif utama. |
| **T-04** | **P3** | Ikon dan label menu sidebar tidak membentuk satu kolom/ritme yang seragam. *(pola sistemik)* | Label `88:2813`/`88:2820`–`88:2825` memakai `x=108/110/112` (selisih **4 px**); pitch vertikal `76/69/71/76/66/69 px`. Pusat x ikon `57–65.5` (rentang **8.5 px**); ukuran ikon **29–46 px**; satu ikon vector bebas `88:2819` (46×35). Selisih pusat ikon–label `9.5–13.5 px`. | Label dan ikon bergeser sedikit; menu terlihat kurang rapi; P3 karena selisih visual kecil. |
| **T-05** | **P3** | 20 hidden fill `#ffffff` pada wrapper/instance ikon. *(pola sistemik)* | **20 node** memiliki fill `#ffffff` dengan `visible:false`: 18 FRAME (`88:2804`, `2808`, `2814`, `2826`, `2828`, `2830`, `2832`, `2834`, `2839`, `2842`, `2848`, `2910`, `2944`, `94:90`, `95:60`, `95:78`, `95:72`, `95:63`) + 2 INSTANCE (`88:2803`, `88:2841`). Tidak ada node `visible:false`. | Berpotensi menjadi kotak putih saat render/ekspor; kebersihan metadata perlu diverifikasi; P3. |
| **T-06** | **P3** | Sebaran vertikal topbar tidak seragam. *(pola sistemik)* | Pusat y: tanggal `88:2837` **66**; lonceng `88:2842` **58**; user `88:2841` **57**; profil `88:2838` **65.5**; panah `88:2839` **71**. Rentang **14 px**. | Topbar tampak tidak sejajar vertikal; P3 karena tidak mengubah isi. |
| **T-07** | **P2** | Area logo memiliki frame kosong dan vector yang overlap dengan image. *(temuan khusus; bukan pola frame logo overlap image 69×57)* | Frame `88:2804` `(24,111)` 69×69, **0 child**, hidden fill, berjarak **4 px** dari image `88:2810` `(97,109)` 98×63 fill `IMAGE` (`image 6`). Vector `88:2805` `(117,123)` 57.5×57.5 overlap image **57.5×49 px** dan turun **8.5 px** di bawah image (`y=180.5` vs `172`). | Berpotensi logo tampak ganda/bergeser atau frame kosong tak terpakai; P2 karena isi image belum diketahui. |
| **T-08** | **P1** | Lima divider tabel berada jauh di luar kartu dan root. *(pola sistemik baru: divider tabel keluar kartu)* | `88:2869` `y=692`, `88:2870` `y=758` (di dalam `Frame 3`), `88:2939` `y=824`, `88:2940` `y=890`, `88:2941` `y=956` (di root): semuanya `986×2`, `r5`, `#e9edf0`, `x=1408..2394`. Kartu `88:2868` kanan `1415`; `Frame 3` kanan `1425`; root kanan `1440`. Overflow kanan: **979 px** (kartu), **969 px** (Frame 3), **954 px** (root). Hanya 32 px divider di dalam root. | Garis berpotensi terpotong root atau memicu overflow horizontal; P1 karena selisih ekstrem. |
| **T-09** | **P2** | Struktur tabel terpecah antara `Frame 3` dan root; kartu melewati `Frame 3` 208 px. | `Frame 3` `88:2867` `(380,472)` 1045×327, `clipsContent:false`, 45 child langsung + 2 vector turunan; kartu `88:2868` lokal `(37,0)` 998×535 → global `417..1415 × 472..1007` (melewati bawah Frame 3 **208 px**). Baris 1–3 teks/tombol di dalam `Frame 3`; baris 4–5 teks/tombol Detail di root; 5 latar pill tetap di `Frame 3` (`95:91`, `95:93`, `95:125`, `95:129`, `95:131`); teks status baris 4–5 `95:133`/`95:135` di root; latar Detail baris 4–5 `88:2923`/`88:2924` di root; 2 divider (`88:2869`/`88:2870`) di `Frame 3`, 3 divider (`88:2939`–`88:2941`) di root; pagination dan panah di root. | Berpotensi menyulitkan clipping/layout dan tampak tidak konsisten saat frame diubah; P2 karena metadata tetap dapat dirender. |
| **T-10** | **P1** | Teks `Detail` liar berada di dalam pill status baris 1 dan overlap dengan teks `Lulus`. | `95:97` absolut `(1185,642)` 56×25, `#182433`; overlap `95:99` `Lulus` `(1197,645)` 56×25 `#096147` sebesar **44×22 px (968 px²)**. Keduanya berada di dalam pill `95:91` `(1160,634)` 115×42. | Teks liar berpotensi tampak dobel/bertabrakan di status baris 1; P1 karena tabrakan langsung pada data utama. |
| **T-11** | **P2** | Bbox header tabel saling overlap, `No` masuk area sidebar, dan `Aksi` keluar root. | Semua header `218×52` di `y=572..624`: `88:2901` `No` `x=341..559` (**39 px** kiri Frame 3, **76 px** kiri kartu, **17 px** masuk sidebar `x<=358`); `88:2902` `Nama Santri` `436..654`; `88:2873` `Tahsin` `665..883`; `88:2874` `Tahfiz` `808..1026`; `88:2875` `Tafsir` `961..1179`; `88:2907` `Status` `1102..1320`; `88:2876` `Aksi` `1246..1464` (**39 px** kanan Frame 3, **24 px** kanan root). Overlap: No/Nama **123×52**, Tahsin/Tahfiz **75×52**, Tahfiz/Tafsir **65×52**, Tafsir/Status **77×52**, Status/Aksi **74×52**. | Header berpotensi tampak bertabrakan atau terpotong; P2 karena teks masih dapat dibaca jika glyph lebih sempit, namun bbox meluber. |
| **T-12** | **P1** | Pagination memiliki kotak duplikat, kotak kosong, label bergeser, dan panah keluar root. *(pola sistemik baru: pagination dengan kotak duplikat/kosong; vector overshoot identik)* | 7 posisi kotak `35×33` di `x=769/808/847/886/925/964/1003`, `y=964`, r2 stroke `#000000`; `88:2908` dan `88:2909` duplikat identik di `(769,964)` (total 8 RECTANGLE). Label `1/2/3/.../10` di `x=812/851/890/929/969`; `...` `88:2921` di `y=964` vs label lain `y=968` (**4 px** naik); kotak pertama dan terakhir kosong. Panah `88:2910` `(792,999,18×36)` dan `88:2944` `(1010,999,18×36)` keluar root bawah **11 px** (`y=1035`); vector `88:2911`/`88:2945` `y=1026.735..1046.19` seluruhnya di bawah root (maks **22.19 px** keluar) dan keluar frame **7.08 px** kanan / **11.19 px** bawah. | Kontrol pagination berpotensi tampak ganda/kosong, angka tidak sejajar, panah terpotong; P1 karena pagination adalah kontrol navigasi utama. |
| **T-13** | **P2** | Panah dropdown filter keluar dari kotak input. | `94:90` `(730,317)` keluar kotak 1 `94:62` (`473..735 × 300..351`) **18 px** kanan / **12 px** bawah; vector `94:91` keluar kotak **27.05/26.3 px**. `95:60` `(955,316)` keluar kotak 2 `94:68` (`769..955`) **23 px** kanan / **11 px** bawah; vector `95:61` keluar kotak **32.05/25.3 px**. `95:78` `(1351,313)` keluar kotak 4 `94:72` (`1178..1358`) **16 px** kanan / **8 px** bawah; vector `95:79` keluar kotak **25.05/22.3 px**. Setiap vector juga keluar frame kanan **9.0465** / bawah **14.2984 px**. Kalender `95:72` `(1107,310,30×30)` pas di kotak 3 `94:70` (margin kanan 7, atas 10, bawah 11). | Panah berpotensi tampak menempel/keluar input atau terpotong; P2 karena field masih terbaca. |
| **T-14** | **P2** | Label, nilai, dan tombol filter tidak konsisten posisi/ukurannya. | Kartu `88:2851` `(418,241)` 998×140 r10 stroke `#dce2e7` + shadow; label `88:2861` `Kelas` `(477,266)` 316×28 overlap `94:66` `(770,266)` 162×28 sebesar **23 px**. Offset kiri label ke kotak: +4/+1/+4/+9 px. Lebar kotak 262/186/155/180 px, gap 34 px. Offset nilai +15/+14/+17/+24 px. `94:80` `Semester` tinggi 30/`textAutoResize:NONE` vs 28; `Ganjil` y311 vs nilai lain y312. Tombol `88:2857` `(750,397)` 297×57 berada **16 px** di bawah kartu; teks `Tampilkan` `88:2859` `(873,412)` 100×29 pusat **+24.5 px** dari pusat tombol; gabungan vector `94:85` + teks pusat **−3.5 px** dari pusat tombol. | Filter berpotensi tampak tidak rapi/bergeser; P2 karena beberapa ketidakcocokan berulang pada seluruh baris filter. |
| **T-15** | **P3** | Ikon panah heading overlap oval dan terlalu dekat dengan teks heading. | Oval `88:2812` `(410,144)` 78×71 r99 `#e5f4f1` opacity 0.99; frame panah `88:2848` `(473,156)` 48×48 overlap oval **15×48 px**; vector `88:2849` `(481,166)` 32×28 stroke `#0c6b53` sw4 hanya **7 px** di dalam oval secara horizontal dan menonjol **25 px** ke kanan; frame berakhir `x=521`, berjarak **3 px** dari teks heading `88:2850` mulai `x=524`. | Komposisi ikon heading berpotensi tampak menumpuk oval/menempel judul; P3 karena tidak mengganggu data. |
| **T-16** | **P2** | Posisi dan gaya isi baris tabel tidak konsisten; sebagian baris berada di root. | Nama x `487` (baris 1–4) vs `486` (baris 5); y `645/714/777/843/912`. Skor kolom pertama x `756/764/761/761/761` (rentang **8 px**); lebar text box skor **61 px** vs **128 px** (baris 1–2 beberapa sel). Pill status y `634/704/769/836/901`; gap `70/65/67/65 px`. Teks `Lulus` bergeser kanan **+7.5 px** (baris 1/3/4) dan **+8.5 px** (baris 5) dari pusat pill; `Tidak Lulus` terpusat. Baris 4–5 teks/tombol Detail di root sedangkan pill `95:129`/`95:131` di `Frame 3`. | Baris berpotensi tampak tidak sejajar; P2 karena terjadi di seluruh tabel data. |
| **T-17** | **P3** | Metadata tipografi tidak lengkap/tidak seragam. | `fontSize` tidak dikembalikan untuk `88:2807`, `88:2838`, `88:2850` (3 teks). `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan untuk seluruh **71 teks**. `lineHeight`: `AUTO` 62 vs `PIXELS 28` 9. `textAutoResize`: `NONE` 62 vs `HEIGHT` 9. | Menghambat verifikasi paritas tipografi dan alignment; P3 karena bukan temuan visual langsung. |
| **T-18** | **P3** | Gaya, radius, stroke, dan wrapper komponen tidak konsisten. | 8 kotak pagination radius `2` stroke `#000000` sw1 vs radius `10`/`7`/`5`/`99` pada komponen lain. Tombol Tampilkan `88:2857` solid `#0c6b53` sw1 vs Export `94:88` fill `#e5f4f1` stroke `#0c6b53` sw2 r7 vs tombol Detail r7 tanpa stroke. Dua shadow hijau (`88:2851`, `88:2868`). Struktur wrapper campuran (`Frame 3` vs elemen tabel langsung root). | Tampilan komponen berpotensi tidak seragam; P3 karena bersifat styling/kebersihan struktur. |

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (18 Potensi) (H)

> Seluruh butir di bawah ini adalah potensi berdasarkan metadata/geometri bounding box, **bukan** hasil inspeksi render visual. Bounding box teks adalah line box, bukan batas glyph; overflow geometri tidak otomatis membuktikan teks/glyph terpotong atau bertabrakan.

| ID | Padanan | Prioritas | Potensi masalah visual | Bukti/rujukan | Belum terverifikasi karena |
|---|---|---|---|---|---|
| **V-01** | T-01 | **P2** | Panah topbar tampak terpotong/hilang karena frame dan vector keluar dari root/frame induk. | `88:2839` keluar root 8 px; `88:2840` keluar frame 9.0465/14.2984 px dan root 17.0465 px; clip true. | Render clipping/piksel belum diperiksa. |
| **V-02** | T-02 | **P2** | Tepi kiri sidebar/highlight terpotong oleh root. | `88:2802` keluar 22/20/66 px; `96:681` keluar 9 px; root clip true. | Bleed mungkin disengaja; render belum dilihat. |
| **V-03** | T-03 | **P1** | Label/ikon `Laporan` pada highlight teal tampak pudar dan highlight tidak melingkupi label dengan pas. | Putih/`#2dd4c0` = **1.86:1**; label lewat kanan highlight 18 px; pusat y +9.5 px; highlight menimpa box Kelola Jadwal 5 px. | Posisi glyph dan render aktual belum diperiksa. |
| **V-04** | T-04 | **P3** | Label menu bergeser 2–4 px, pitch antarmenu tidak seragam, dan pusat ikon bergeser hingga 8.5 px. | x `108/110/112`; pitch `76/69/71/76/66/69`; pusat ikon `57..65.5`; ukuran ikon 29–46 px. | Kesejajaran optis dan glyph aktual belum diperiksa. |
| **V-05** | T-05 | **P3** | 20 hidden fill putih berpotensi menjadi kotak putih saat render/ekspor. | 20 node fill `#ffffff` `visible:false` (18 FRAME + 2 INSTANCE). | Perilaku renderer terhadap fill `visible:false` belum diuji. |
| **V-06** | T-06 | **P3** | Item topbar tampak tidak sejajar vertikal; panah paling rendah. | Pusat y `57..71`, rentang 14 px. | Persepsi optis dan render aktual belum diperiksa. |
| **V-07** | T-07 | **P2** | Logo dapat tampak ganda/bergeser karena vector overlap image dan frame logo kosong. | Vector `88:2805` overlap image `88:2810` **57.5×49 px**, turun 8.5 px; frame `88:2804` 0 child berjarak 4 px dari image. **Bukan** pola frame-image 69×57. | Isi `image 6` dan komposisi logo aktual belum dapat dipastikan. |
| **V-08** | T-08 | **P1** | Divider tabel tampak sebagai garis panjang di luar kartu atau terpotong root. | 5 divider `x=1408..2394`; keluar kartu 979 px, Frame 3 969 px, root 954 px; hanya 32 px di root. | Render clipping/garis aktual belum diperiksa. |
| **V-09** | T-09 | **P2** | Tabel tampak terpecah dan kartu melewati `Frame 3`, sehingga clipping/layout berpotensi tidak konsisten. | Kartu 535 px vs Frame 3 327 px, melewati 208 px; baris 4–5 di root; pill di Frame 3; pagination di root. | Perilaku render dan tujuan struktur belum dipastikan. |
| **V-10** | T-10 | **P1** | Teks `Detail` liar dapat tampak dobel/bertabrakan dengan status `Lulus` di baris 1. | `95:97` overlap `95:99` **44×22 px** di dalam pill `95:91`. | Urutan layer dan render glyph belum diperiksa. |
| **V-11** | T-11 | **P2** | Header tabel tampak bertabrakan; `No` masuk area sidebar dan `Aksi` keluar root. | `No` `x=341..559`: 17 px masuk area sidebar (`x<=358`), berpotensi tumpang tindih dengan sidebar; 39 px kiri Frame 3/76 px kiri kartu. `Aksi` `x=1246..1464`: 39 px kanan Frame 3/24 px kanan root. Overlap bbox 65–123×52 px. **Tumpang tindih dengan sidebar belum terverifikasi visual.** | Posisi glyph/alignment dan render clipping belum diperiksa. |
| **V-12** | T-12 | **P1** | Pagination tampak ganda/kosong, angka tidak sejajar, dan panah terpotong. | `88:2908`/`88:2909` duplikat; kotak pertama/terakhir kosong; `...` 4 px naik; panah keluar root 11 px; vector seluruhnya di bawah root (maks 22.19 px). | Render kontrol pagination dan glyph belum diperiksa. |
| **V-13** | T-13 | **P2** | Panah dropdown tampak keluar dari kotak input atau terpotong frame. | Frame keluar kotak 18/12, 23/11, 16/8 px; vector keluar kotak hingga 32.05 px; vector keluar frame 9.0465/14.2984 px. | Clipping dan posisi glyph panah belum dilihat. |
| **V-14** | T-14 | **P2** | Filter tampak tidak rata: label overlap, nilai bergeser, tombol di luar kartu. | Label overlap 23×28 px; offset label +4/+1/+4/+9; offset nilai +15/+14/+17/+24; tombol 16 px di bawah kartu; teks tombol +24.5 px dari pusat. | Alignment glyph dan persepsi optis belum diperiksa. |
| **V-15** | T-15 | **P3** | Ikon panah heading tampak menumpuk oval dan terlalu dekat judul. | Frame overlap oval 15×48 px; vector menonjol 25 px; gap frame–judul 3 px. | Render komposisi/ikon belum diperiksa. |
| **V-16** | T-16 | **P2** | Baris tabel tampak tidak sejajar dan status `Lulus` tidak terpusat. | Nama x487/486; skor x756–764; lebar box 61 vs 128; pill gap 65–70; `Lulus` +7.5/+8.5 px; baris 4–5 terpecah. | Posisi glyph dan render baris belum diperiksa. |
| **V-17** | T-17 | **P3** | Paritas tipografi dan alignment sulit diverifikasi; beberapa teks berukuran tidak diketahui. | fontSize hilang 3 teks; alignment 71 teks tidak dikembalikan; lineHeight AUTO 62/PIXELS 28 9; textAutoResize NONE 62/HEIGHT 9. | Font metrics, glyph bounds, dan render belum tersedia. |
| **V-18** | T-18 | **P3** | Komponen tampak tidak seragam (radius/stroke/wrapper). | Pagination r2 `#000000` vs komponen r10/r7/r5/r99; Tampilkan solid vs Export outline; Detail tanpa stroke; 2 shadow; wrapper campuran. | Perbedaan stilistika perlu render untuk menilai dampak. |

### 9.2 Perlu Konfirmasi Konten (8 Butir) (J)

1. **Tanggal topbar** — `88:2837` berisi `Kamis, 15 Oktober  2026` dengan **dua spasi** sebelum `2026`. Kalender 2026: 15 Oktober 2026 memang **Kamis**, jadi nama hari cocok. Konfirmasi apakah spasi ganda disengaja dan apakah tanggal harus statis atau mengikuti tanggal aktual (audit dilakukan 21 Desember 2026).
2. **Copy heading dan label** — heading `88:2850` mengulang `Nilai Santri` (`Nilai Santri` / `Kelola Nilai Santri TQA Darussalam`); label filter `94:66` memakai `Mata Pelajran` (typo) sedangkan menu sidebar `88:2821` memakai `Mata Pelajaran`; menu `88:2822` memakai `Kelola kelas` (huruf `k` kecil); `Logout`/`Export` berbahasa Inggris di antara label Indonesia. Konfirmasi penulisan yang dimaksud.
3. **Data dummy/duplikat** — `Welly Zahra` muncul tiga kali (baris 1, 4, 5) dengan skor berbeda; `Welly Cantik` dan `Welly Imoet` juga dipakai. Konfirmasi apakah ini data dummy dan apakah tiga baris `Welly Zahra` memang disengaja.
4. **Aturan kelulusan** — baris 2 (`0/30/50`) berstatus `Tidak Lulus`, sedangkan baris lain yang memiliki nilai lebih tinggi berstatus `Lulus`. Konfirmasi ambang/aturan `Lulus`/`Tidak Lulus` serta apakah nilai harus dihitung otomatis.
5. **Pagination** — label `1, 2, 3, ..., 10` tidak sesuai dengan hanya **5 baris data**; terdapat kotak duplikat `88:2908`/`88:2909`, kotak pertama/terakhir kosong, dan tidak ada state halaman aktif/jumlah halaman. Konfirmasi jumlah halaman, data per halaman, dan perilaku panah.
6. **Hubungan menu `Laporan` dengan halaman `Nilai Santri`** — menu sidebar yang ter-highlight adalah `Laporan` (`88:2824`, highlight `96:681`), bukan menu `Nilai Santri`. **Hipotesis:** kartu `NILAI` di hub Laporan (`Desktop - 14`) mengarah ke halaman ini, sehingga highlight `Laporan` kemungkinan **disengaja** sebagai induk modul. Tetap perlu konfirmasi apakah highlight ini benar atau seharusnya menu lain.
7. **Nilai default filter dan aksi** — filter menampilkan default `Mutawassit A`, `Tahsin`, `2026`, `Ganjil`. Konfirmasi apakah default ini disengaja, apa perilaku tombol `Tampilkan`, bagaimana `Export` bekerja (format/kolom/rentang data), dan apa arti vector putih `94:85` di dalam tombol Tampilkan (ikon atau hiasan).
8. **State UI yang diharapkan** — belum terlihat state dropdown terbuka, loading, empty, error, modal, notifikasi, maupun state tombol nonaktif. Konfirmasi state yang perlu dirancang untuk filter, tabel, `Export`, `Detail`, dan pagination.

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

### 10.1 Kendala pembacaan FigCraft

- **0 node unik gagal diperoleh**: seluruh **165 node** berhasil dibaca dan dihitung.
- Root `88:2801` dengan 87 child langsung dan `Frame 3` `88:2867` dengan 45 child langsung sempat terdegradasi otomatis karena jumlah child besar; data dilengkapi dengan pembacaan per node/lewat parent.
- Traversal paralel sempat mengalami timeout `Unable to establish connection to Figma after 10 seconds` dan `get_node_info timed out after 30000ms`; pembacaan berurutan/lewat parent berhasil memulihkan data.
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel yang dilakukan.
- Seluruh teks dibaca per node melalui `nodes(method: "get")`.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, anti-aliasing, clipping piksel, posisi glyph, ketebalan shadow, dan hasil blend opacity belum diperiksa.
2. **Text alignment dan glyph**: `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan untuk seluruh **71 TEXT**; batas glyph, font metrics, actual text width, dan line-break aktual tidak tersedia.
3. **Metadata font tidak lengkap**: `fontSize` tidak dikembalikan untuk `88:2807`, `88:2838`, dan `88:2850`; distribusi weight/size per node tidak seluruhnya tersedia dalam ringkasan.
4. **Prototype/interaksi**: `reactions`, tujuan navigasi, link, keyboard focus, state hover/focus/disabled/loading/error, dan perilaku tombol `Tampilkan`/`Export`/`Detail`/pagination tidak dikembalikan.
5. **Auto Layout dan constraints**: `layoutMode`, padding, `itemSpacing`, alignment sumbu, dan responsive constraints/breakpoints tidak dikembalikan untuk node mana pun.
6. **Komponen**: `componentId`/`mainComponent`, nama komponen sumber, overrides, dan properti instance untuk `88:2803`/`88:2841` tidak dikembalikan.
7. **Design token/style**: tidak ada `boundVariables` atau referensi style yang dikembalikan; kepatuhan design system tidak dapat diverifikasi menyeluruh.
8. **Isi aset gambar**: konten/piksel `88:2810` (`image 6`, fill `IMAGE`) tidak dapat dibaca; bentuk logo sebenarnya tidak diketahui.
9. **Batas visual fill tersembunyi**: status **20 hidden fill** `#ffffff` diketahui dari metadata, tetapi apakah benar-benar tidak tampil di semua renderer/ekspor belum diuji.
10. **Opacity/blendMode/strokeAlign**: node-level opacity selain `88:2812` (0.99) dan `95:74` (0.2), `blendMode`, serta `strokeAlign` tidak dikembalikan.
11. **Makna data dan status desain**: apakah data nilai final/dummy, apakah spasi ganda/typo disengaja, dan apakah susunan saat ini draft atau final tidak dapat dipastikan.
12. **Halaman/frame lain**: hanya `Desktop - 16` (`88:2801`) yang diaudit; relasi ke 31 frame lain pada `Page 1` tidak diverifikasi.

---

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **165 node** (1 root + 87 child langsung + 77 internal); **71 node `TEXT`**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **18** (`T-01`–`T-18`; P1 = 4, P2 = 8, P3 = 6).
- **Potensi masalah visual belum diverifikasi**: **18** (`V-01`–`V-18`; P1 = 4, P2 = 8, P3 = 6).
- **Total temuan + potensi visual**: **36**.
- **Perlu konfirmasi konten**: **8 butir** (lihat §9.2, tidak termasuk 18 potensi visual).
- **Total butir audit**: **44** (18 temuan metadata + 18 potensi visual + 8 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan metadata yang terbukti kritis/blocking. |
| **P1** | 4 (`T-03`, `T-08`, `T-10`, `T-12`) | 4 (`V-03`, `V-08`, `V-10`, `V-12`) | 8 | Kontras/misalignment menu aktif, divider keluar kartu, teks Detail liar, pagination ganda/kosong. |
| **P2** | 8 (`T-01`, `T-02`, `T-07`, `T-09`, `T-11`, `T-13`, `T-14`, `T-16`) | 8 (`V-01`, `V-02`, `V-07`, `V-09`, `V-11`, `V-13`, `V-14`, `V-16`) | 16 | Panah topbar, bleed sidebar, area logo, struktur tabel, header, panah filter, filter, baris tabel. |
| **P3** | 6 (`T-04`, `T-05`, `T-06`, `T-15`, `T-17`, `T-18`) | 6 (`V-04`, `V-05`, `V-06`, `V-15`, `V-17`, `V-18`) | 12 | Ritme ikon sidebar, hidden fill, topbar vertikal, heading, metadata tipografi, styling. |
| **Total** | **18** | **18** | **36** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** — ambil screenshot/ekspor `Desktop - 16` untuk memeriksa keterbacaan menu `Laporan` (`T-03`), divider tabel (`T-08`), teks `Detail` liar (`T-10`), dan pagination (`T-12`).
2. **Perbaiki kontras dan geometri menu aktif (P1)** — ganti warna teks/ikon `88:2824`/`88:2833` atau highlight `96:681` agar mencapai ambang kontras; selaraskan label dengan highlight.
3. **Perbaiki divider tabel (P1)** — pendekkan `88:2869`, `88:2870`, `88:2939`–`88:2941` agar berada di dalam kartu dan root, lalu verifikasi clipping.
4. **Hapus/relokasi teks liar `Detail` (P1)** — hapus `95:97` atau pindahkan ke tombol Detail baris 1 agar tidak overlap `Lulus` `95:99`.
5. **Desain ulang pagination (P1)** — hilangkan duplikat `88:2908`/`88:2909`, isi kotak pertama/terakhir sesuai pola, sejajarkan label, dan pindahkan panah/vector ke dalam root.
6. **Rapikan struktur tabel (P2)** — satukan baris 4–5 dan seluruh elemen tabel ke dalam satu container, selaraskan header (`T-11`), dan perbaiki posisi baris (`T-16`).
7. **Rapikan filter (P2)** — pisahkan label `Kelas`/`Mata Pelajran` yang overlap, samakan offset label/nilai, dan letakkan tombol Tampilkan di dalam kartu (`T-14`); posisikan panah dropdown di dalam input (`T-13`).
8. **Rapikan sidebar, topbar, dan logo (P2/P3)** — evaluasi bleed sidebar/highlight (`T-02`), seragamkan ikon/label (`T-04`), sejajarkan topbar (`T-06`), dan bereskan area logo (`T-07`).
9. **Uji hidden fill dan styling (P3)** — uji perilaku 20 hidden fill `#ffffff` (`T-05`) dan seragamkan radius/stroke/wrapper (`T-18`).
10. **Konfirmasi konten (8 butir)** — selesaikan pertanyaan §9.2 sebelum desain dijadikan acuan final implementasi.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** — seluruh **165 node** (1 root + 87 child langsung + 77 internal) berhasil dibaca; identitas frame, fungsi halaman, hierarki, **71 teks**, warna, properti visual, geometri, dan kontras terhitung telah didokumentasikan. Total temuan metadata **18** (`T-01`–`T-18`).
- **Audit visual: belum lengkap** — belum ada pemeriksaan screenshot/render, sehingga **18 potensi visual** (`V-01`–`V-18`) serta dampak tampilan dari temuan `T-*` tetap berstatus potensi. Diperlukan verifikasi visual, terutama kelompok P1, sebelum desain dijadikan acuan final penyelarasan website.
- **Konten**: terdapat **8 butir** yang perlu konfirmasi konten (§9.2).
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-16.md`.

