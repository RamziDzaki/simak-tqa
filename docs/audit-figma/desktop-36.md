# Audit Desain Figma — Layar Lupa Password (`Desktop - 36`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 36** (`359:134`) · Tanggal audit: 2026-12-21 s.d. 2026-12-22.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `ping`, `nodes(method: "get")`, `nodes(method: "get_batch")`, dan `nodes(method: "list")`. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Konvensi koordinat: **root-local** (0..1440 × 0..1024) memakai `x`/`y` FigCraft apa adanya; anak GROUP **tidak** menambah offset GROUP, anak FRAME menambah posisi frame induknya.
> Rujukan halaman: `Desktop - 36` adalah **variasi state dari alur login/otentikasi** - kartu dialog Lupa Password 538×425 di tengah layar, **tanpa sidebar/topbar**. Peran (Admin/Guru) tidak dapat ditentukan dari menu karena frame ini tidak memiliki menu.

## 0. Langkah 0 — Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **28 ms**). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** `Desktop - *` (semua 1440×1024). Audit ini membaca hanya node target `359:134`.

| No | Nama Frame | Node ID | Status |
|---:|---|---|---|
| 1-31 | Desktop - 1 .. Desktop - 35 (31 frame, sesuai daftar `point.md`) | lihat `point.md` | Sudah diaudit |
| 32 | Desktop - 36 | `359:134` | Diaudit di dokumen ini |

**Rekap Langkah 0:** 32 frame total; **32 dari 32** diaudit setelah dokumen ini; **0 frame** tersisa. Desktop - 8, 12, 20, 26 tidak ditemukan di Page 1.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **28 ms** |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `359:134`, nama `Desktop - 36`, tipe `FRAME` |
| Posisi root di page | `x=-1248`, `y=849` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **0 node** |
| Jumlah child langsung | **7 node** (4 `TEXT` + 3 non-teks) |
| Total node unik | **8 node** = 1 root + 7 child langsung + **0 internal** |
| Kedalaman maksimum | **1** |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 7 |
| Node gagal diperoleh | **0 node** — seluruh 8 node berhasil dibaca |

Distribusi tipe seluruh 8 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 1 | 1 | 0 | 0 |
| `RECTANGLE` | 3 | 0 | 3 | 0 |
| `TEXT` | 4 | 0 | 4 | 0 |
| **Total** | **8** | **1** | **7** | **0** |

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 36` adalah kartu dialog **Lupa Password** di tengah layar (1440×1024). Berdasarkan data:

- **Teks**: judul/instruksi `Lupa Password Masukkan email Anda untuk menerima tautan reset password` (`359:167`, satu teks 70 karakter tanpa newline), label `Email Terdaftar` (`359:185`), isi tombol `Kirim Link Reset` (`359:190`), tautan `Kembali Login` (`359:193`).
- **Struktur**: kartu `359:178` 538×425 putih (stroke `#dce2e7`, shadow), input `359:183` 433×64, tombol `359:188` 433×50 `#0c6b53`.
- **Jenis halaman: variasi state dari alur login/otentikasi** - tanpa sidebar/topbar; halaman login `Desktop - 1` memiliki tautan `Lupa Password?` (`4:88`). Tidak ada scrim/backdrop eksplisit.
- **Judul sama dengan frame lain?** Pencarian FigCraft `Lupa Password` hanya menemukan `4:88` (tautan di Desktop - 1) dan `359:167` - **tidak ada frame lain berjudul sama**.
- **Peran**: tidak dapat ditentukan dari menu sidebar (frame tidak memiliki sidebar/menu). **Menu aktif**: tidak ada.
- Tidak ada modal, dropdown, empty/error/loading state tambahan - satu state statis.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `359:134` memiliki **7 child langsung**: 3 RECTANGLE (`359:178` kartu 538×425, `359:183` input 433×64, `359:188` tombol 433×50) dan 4 TEXT (`359:167`, `359:185`, `359:190`, `359:193`).
- **Tidak ada wrapper, sidebar, atau topbar**; kedalaman maksimum 1 dan seluruh child adalah leaf.
- **4 node `TEXT`**.
- **Tidak ada INSTANCE dan tidak ada GROUP** di frame ini.
- **0 hidden fill**.
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan 7 child langsung

| Kelompok | Node |
|---|---|
| Kartu dialog | `359:178` RECTANGLE 538×425 |
| Field input | `359:183` RECTANGLE 433×64 |
| Tombol | `359:188` RECTANGLE 433×50 |
| Teks | `359:167` judul · `359:185` label · `359:190` teks tombol · `359:193` tautan |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 36 (359:134, FRAME 1440×1024, clipsContent:true, 7 child langsung)
├─ 359:178 RECT kartu 538×425 di (451,284) - stroke #dce2e7 w1, shadow
├─ 359:167 TEXT judul/instruksi (556,343) 328×99
├─ 359:185 TEXT Email Terdaftar (410,464) 316×33
├─ 359:183 RECT input 433×64 di (505,497) - stroke #dce2e7 w1
├─ 359:188 RECT tombol 433×50 di (505,576)
├─ 359:190 TEXT Kirim Link Reset (563,584) 316×33
└─ 359:193 TEXT Kembali Login (562,641) 316×33
```

## 4. Inventaris Komponen Non-Teks (4 Node) (C)

> Seluruh **4 node `TEXT`** dirinci pada §5. Bagian ini memuat **4 node non-teks** = root 1 + 3 child langsung non-teks + 0 internal.

| Node ID | Nama / peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `359:134` | Desktop - 36 (root) | FRAME | - | 1440×1024 | fill #f9fafc, clips true |
| `359:178` | Kartu dialog | RECTANGLE | (451,284) | 538×425 | fill #ffffff, stroke #dce2e7 w1, shadow `#61b55c80` r4 0.5 |
| `359:183` | Field input | RECTANGLE | (505,497) | 433×64 | fill #ffffff, stroke #dce2e7 w1 |
| `359:188` | Tombol | RECTANGLE | (505,576) | 433×50 | fill #0c6b53 |

Tidak ada INSTANCE, GROUP, FRAME ikon, atau hidden fill di frame ini.

## 5. Tipografi dan Seluruh Teks (4 Node `TEXT`) (D)

| Node ID | Teks persis | Kar. | Font | Ukuran | Warna | Box (x,y; W×H) |
|---|---|---:|---|---:|---|---|
| `359:167` | `Lupa Password Masukkan email Anda untuk menerima tautan reset password` | 70 | tidak tersedia | tidak tersedia | **tidak dikembalikan** | (556,343); 328×99 |
| `359:185` | `Email Terdaftar` | 15 | Poppins SemiBold | 16 | #0c6b53 | (410,464); 316×33 |
| `359:190` | `Kirim Link Reset` | 16 | Poppins Bold | 17 | #ffffff | (563,584); 316×33 |
| `359:193` | `Kembali Login` | 13 | Poppins SemiBold | 16 | #1d4ed8 | (562,641); 316×33 |

**Atribut**: lineHeight PIXELS 3 (`359:185`, `359:190`, `359:193`) / tidak tersedia 1 (`359:167`); letterSpacing PERCENT 0 ×4; textAutoResize NONE ×4; textAlign tidak dikembalikan ×4.

**Catatan `359:167`**: dibaca ulang langsung (node penuh) - `fills`, `fontName`, `fontSize`, dan `lineHeight` tetap tidak dikembalikan. Tidak dapat ditentukan apakah teks memakai style campuran per rentang atau tanpa fill; FigCraft tidak menyediakan pembacaan per rentang teks (keterbatasan).

### Ringkasan teks

| Font | Jumlah | Ukuran | Jumlah | Warna | Jumlah |
|---|---|---|---|---|---|
| Poppins SemiBold | 2 | 16 | 2 | #0c6b53 | 1 |
| Poppins Bold | 1 | 17 | 1 | #ffffff | 1 |
| Tidak tersedia | 1 (359:167) | Tidak tersedia | 1 (359:167) | #1d4ed8 | 1 |
| | | | | tidak dikembalikan | 1 (359:167) |

### Verifikasi konsistensi

- Jumlah baris tabel = **4** = 4 node TEXT pada distribusi tipe.
- Total karakter 70+15+16+13 = **114**.
- 1 root + 7 child langsung + 0 internal = **8** = jumlah bucket kedalaman (1+7).

## 6. Warna dan Seluruh Properti Visual (E)

- **Fill (7 solid, 0 IMAGE, 0 hidden):** `#ffffff` 3 (`359:178`, `359:183`, `359:190`) · `#0c6b53` 2 (`359:185`, `359:188`) · `#1d4ed8` 1 (`359:193`) · `#f9fafc` 1 (`359:134`).
- **Stroke (2):** `#dce2e7` w1 pada `359:178` dan `359:183`.
- **Radius (jumlah 8):** `0` 1 · `5` 1 · `10` 1 · `30` 1 · tanpa atribut 4 = **8**.
- **Shadow:** DROP_SHADOW r4 `#61b55c80` opacity 0.5 pada **1 node** (`359:178`).
- **Opacity selain 1:** tidak ada.
- **Kontras:**

| Teks | Warna | Latar | Rasio |
|---|---|---|---:|
| 359:185 `Email Terdaftar` | #0c6b53 | kartu #ffffff | **6.47** |
| 359:190 `Kirim Link Reset` | #ffffff | tombol #0c6b53 | **6.47** |
| 359:193 `Kembali Login` | #1d4ed8 | kartu #ffffff | **6.70** |
| 359:167 | tidak dikembalikan | - | tidak dapat dihitung |

- **Chip status:** tidak ada; palet status admin (`#e6f8ec/#096147`, `#fee2e2/#a51f23`) tidak muncul.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

**Rumus konversi (satu kalimat):** root-local(n) = x/y FigCraft apa adanya (tanpa container perantara di frame ini); halaman = (-1248 + x, 849 + y).

| Elemen | Box | Catatan |
|---|---|---|
| Kartu `359:178` | (451,284); 538×425 | pusat (720,496.5) vs pusat root (720,512) → **dx 0, dy -15.5**; margin root kiri 451/atas 284/kanan 451/bawah 315 |
| Judul `359:167` | (556,343); 328×99 | padding kiri **105** = kanan **105** |
| Label `359:185` | (410,464); 316×33 | **41 px keluar kiri kartu** (410 vs 451) |
| Input `359:183` | (505,497); 433×64 | padding kiri **54**, kanan **51** |
| Tombol `359:188` | (505,576); 433×50 | padding kiri **54**, kanan **51** |
| Teks tombol `359:190` | (563,584); 316×33 | padding dalam tombol **58/8/59/9**; pusat dx -0.5/dy -0.5 |
| Tautan `359:193` | (562,641); 316×33 | pusat x 720 |

Jarak: judul→label **22**; label→input **0** (menempel di y=497); input→tombol **15**; tombol→tautan **15**; tautan bawah→kartu bawah **35**.

## 8. Temuan Terkonfirmasi dari Metadata (3 Temuan) (G)

| Pola | Ada? | Bukti |
|---|---|---|
| 1. Panah topbar ter-clip | **-** | tidak ada topbar/panah |
| 2. Highlight menu 1.86:1 | **-** | tidak ada sidebar/menu |
| 3. Sidebar keluar root | **-** | tidak ada sidebar |
| 4. Ikon sidebar tidak seragam | **-** | tidak ada sidebar |
| 5. Hidden fill | **-** | 0 hidden fill |
| 6. Logo overlap | **-** | tidak ada logo |
| 7. Topbar tidak sejajar | **-** | tidak ada topbar |
| 8. Vector panah melewati induk | **-** | tidak ada panah |
| 9. Divider keluar kartu | **-** | tidak ada divider (2 stroke #dce2e7 adalah border kartu/input) |
| 10. Pagination duplikat | **-** | tidak ada pagination |
| 11. Palet status | **-** | tidak ada chip status |

| ID | Prio | Temuan | Bukti Node ID dan angka |
|---|---|---|---|
| T-01 | **P2** | Label keluar dari kartu. | `359:185` (410,464) 316×33 → kiri **410** vs kartu `359:178` kiri **451** = **41 px** keluar kiri (overflow bbox komponen utama). |
| T-02 | **P3** | Padding input/tombol tidak simetris. | `359:183` dan `359:188`: kiri **54** vs kanan **51** (selisih 3 px). |
| T-03 | **P3** | Kartu tidak di tengah vertikal root. | `359:178` pusat y **496.5** vs root **512** → **-15.5 px** (horizontal dx 0). |

**Rekap T: P1 = 0; P2 = 1 (T-01); P3 = 2 (T-02, T-03). Total 3.**

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual (3 Potensi) (H)

| ID | T | Prio | Potensi masalah visual | Belum terverifikasi karena |
|---|---|---|---|---|
| V-01 | T-01 | **P2** | Label `Email Terdaftar` berpotensi tampak menonjol keluar kartu 41 px di kiri | Bbox teks adalah line box, bukan batas glyph; render belum diperiksa |
| V-02 | T-02 | **P3** | Input/tombol berpotensi tampak 3 px tidak simetris terhadap kartu | Selisih kecil; render belum diperiksa |
| V-03 | T-03 | **P3** | Kartu berpotensi tampak 15.5 px terlalu tinggi dari tengah layar | Persepsi optis butuh render |

**Rekap V: P1 = 0; P2 = 1 (V-01); P3 = 2 (V-02, V-03). Total 3.**

### 9.2 Perlu Konfirmasi Konten (7 Butir: J.1–J.7) (J)

#### J.1 Teks
- `Lupa Password Masukkan email Anda untuk menerima tautan reset password` (`359:167`, 70 karakter, satu teks tanpa newline - judul dan instruksi menyatu).
- `Email Terdaftar` (`359:185`); `Kirim Link Reset` (`359:190`); `Kembali Login` (`359:193`).

#### J.2 Duplikat / struktur
- Tidak ada node duplikat; 1 kartu + 1 input + 1 tombol + 4 teks = 8 node.

#### J.3 State UI
- Input **kosong tanpa placeholder** (tidak ada teks placeholder).
- State fokus, error, sukses, dan loading **tidak ada** di data - satu state statis.
- Konfirmasi: state mana yang perlu dirancang.

#### J.4 Typo/karakter khusus
- Judul dan instruksi menyatu tanpa pemisah baris.
- Tidak ada spasi ganda; `Kirim Link Reset` dan `Kembali Login` berkapitalisasi judul.

#### J.5 Akun
- Tidak ada elemen akun di frame ini.

#### J.6 Hubungan dengan tautan `Lupa Password?` (4:88)
- Teks `Lupa Password?` ada di Desktop - 1 (`4:88`); frame ini berjudul `Lupa Password`.
- Kecocokan teks mendukung hipotesis halaman tujuan, tetapi **reactions/prototype tidak tersedia** sehingga belum dapat dipastikan.

#### J.7 Ruang terhadap batas root
- Kartu `451..989 × 284..709` → margin kiri **451**, atas **284**, kanan **451**, bawah **315**; seluruh isi (termasuk label 410) berada di dalam root 1440×1024.

**Verifikasi konsistensi:** 3 T (P1=0, P2=1, P3=2) ↔ 3 V (P1=0, P2=1, P3=2) ↔ 7 butir J (`J.1`-`J.7`).

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

- **Node gagal: 0** dari **8 node**. Tidak ada timeout.
- **textAlign**: tidak dikembalikan untuk 4/4 teks: `359:167, 359:185, 359:190, 359:193`.
- **fontName/fontSize/lineHeight/fills**: tidak dikembalikan untuk `359:167` (dibaca ulang langsung; fills tetap kosong) - style campuran per rentang tidak dapat dibaca karena tidak ada API segmen.
- **reactions/prototype**: tidak dikembalikan untuk 8 node; hubungan `359:167` dengan tautan `Lupa Password?` `4:88` di Desktop - 1 tidak dapat dipastikan.
- **layoutMode/constraints**, **componentId**: tidak dikembalikan (tidak ada INSTANCE di frame ini).
- **Butuh render**: clipping visual, tabrakan glyph, keterbacaan, urutan z, hasil shadow.

## 11. Rekap, Matriks Prioritas, dan Kesimpulan

### 11.1 Rekap

- **Node unik**: **8 node** (1 root + 7 child langsung + 0 internal); **4 node `TEXT`** (114 karakter); **1 node berchild**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **3** (`T-01`–`T-03`; P1 = 0, P2 = 1, P3 = 2).
- **Potensi masalah visual belum diverifikasi**: **3** (`V-01`–`V-03`; P1 = 0, P2 = 1, P3 = 2).
- **Total temuan + potensi visual**: **6**.
- **Perlu konfirmasi konten**: **7 butir** (`J.1`–`J.7`).
- **Total butir audit**: **13** (3 temuan metadata + 3 potensi visual + 7 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 0 | 0 | 0 | Tidak ada. |
| **P2** | 1 (`T-01`) | 1 (`V-01`) | 2 | Label keluar kartu 41 px. |
| **P3** | 2 (`T-02`, `T-03`) | 2 (`V-02`, `V-03`) | 4 | Padding 54/51; kartu 15.5 px di atas tengah. |
| **Total** | **3** | **3** | **6** | |

### 11.3 Rekomendasi

1. Geser label `Email Terdaftar` ke dalam kartu (kiri ≥ 451).
2. Samakan padding kiri/kanan input dan tombol (54 vs 51).
3. Pertimbangkan posisi vertikal kartu (-15.5 px dari tengah) bila memang ingin di tengah.
4. Konfirmasi state UI (placeholder/fokus/error/sukses/loading) dan hubungan dengan tautan `Lupa Password?`.

### 11.4 Kesimpulan

- **Audit metadata: lengkap** - 8 node dibaca. Total temuan **3** (P1 = 0, P2 = 1, P3 = 2).
- **Audit visual: belum lengkap** - **3 potensi visual** tetap berstatus potensi.
- **Hubungan halaman**: variasi state alur login (Lupa Password), tanpa sidebar sehingga peran tidak dapat ditentukan; bukan modal/state overlay penuh.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi di `docs/audit-figma/desktop-36.md`.
