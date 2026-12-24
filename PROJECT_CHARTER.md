# SIMAK TQA Darussalam

## Sistem Informasi Manajemen Akademik TQA Darussalam

Disusun oleh:

| Nama | NIM |
|---|---|
| MAYSA SUWANDI PUTRI | 2417020047 |
| WELLY ZAHRA | 2417020034 |
| RAMZI ADZAKI | 2217020168 |
| PUSPA AGUSTIA | 2317020026 |
| KASYFU KHABIR | 2417020051 |

Dosen Pengampu:

HADITYA PRASETYO, S.KOM, M.KOM

PROGRAM STUDI SISTEM INFORMASI FAKULTAS SAINS DAN TEKNOLOGI

UNIVERSITAS ISLAM NEGERI IMAM BONJOL PADANG 2026

---

# KATA PENGANTAR

Puji syukur kehadirat Allah SWT atas segala rahmat dan karunia-Nya sehingga kami dapat menyelesaikan laporan project yang berjudul “SIMAK TQA Darussalam (Sistem Informasi Manajemen Akademik TQA Darussalam)” dengan baik.

Laporan ini disusun untuk memenuhi tugas pada mata kuliah Manajemen Proyek Sistem Informasi yang diampu oleh Bapak Haditya Prasetyo, S.Kom., M.Kom. Laporan ini juga menjadi bagian dari penerapan ilmu dalam bidang Sistem Informasi, khususnya dalam proses analisis, perancangan, dan pengembangan sistem informasi berbasis web.

Project ini bertujuan untuk membantu proses pengelolaan data akademik di TQA darussalam agar dapat dilakukan secara lebih terstruktur dan terintegrasi. Sistem yang dikembangkan mencakup pengelolaan data santri, guru, kelas, kapasitas kelas, jadwal, kehadiran, nilai, dan subbab pembelajaran.

Sistem memiliki dua pengguna, yaitu Admin dan Guru. Dalam proses kehadiran, setiap santri memiliki QR Code yang dicetak sebagai identitas. QR Code tersebut dipindai oleh Guru menggunakan kamera untuk mencatat kehadiran. Selain itu, sistem menyediakan pencatatan kehadiran secara manual apabila proses pemindaian QR Code tidak dapat dilakukan.

Dalam penyusunan laporan dan pengembangan project ini, kami memperoleh bantuan, arahan, serta dukungan dari berbagai pihak. Oleh karena itu, kami mengucapkan terima kasih kepada Bapak Haditya Prasetyo, S.Kom., M.Kom selaku dosen pengampu mata kuliah Manajemen Proyek Sistem Informasi, pihak TQA Darussalam, serta semua pihak yang telah memberikan bantuan selama proses pelaksanaan project ini.

Kami menyadari bahwa laporan ini masih memiliki kekurangan. Oleh karena itu, kritik dan saran yang membangun sangat kami harapkan untuk penyempurnaan laporan maupun pengembangan sistem di masa yang akan datang. Semoga laporan dan project ini dapat memberikan manfaat bagi TQA Darussalam serta menjadi sarana bagi kami untuk menerapkan ilmu yang telah diperoleh selama perkuliahan.

Padang, 24 September 2026

Kelompok 2

---

# DAFTAR ISI

BAB I ................................................................................................................. 1

PENDAHULUAN ............................................................................................. 1

1.1 Latar Belakang ........................................................................................ 1

1.2 Rumusan Masalah ................................................................................... 2

1.3 Tujuan Proyek ......................................................................................... 3

1.4 Manfaat Proyek ....................................................................................... 4

BAB II ................................................................................................................ 7

ANALISIS KEBUTUHAN DAN PERANCANGAN SISTEM .......................... 7

2.1 Latar Belakang ........................................................................................ 7

2.2 Tujuan Sistem .......................................................................................... 8

2.3 Metode Pengembangan Sistem ............................................................... 8

2.4 Analisis Kebutuhan Sistem .................................................................. 11

2.4.1 Kebutuhan Fungsional ...................................................................... 11

2.4.2 Kebutuhan Non-Fungsional .............................................................. 13

2.5 Analisis Pengguna dan Organisasi ...................................................... 14

2.5.1 Profil Organisasi ............................................................................... 14

2.5.2 Analisis Pengguna ............................................................................. 15

2.6 Proses Bisnis ........................................................................................... 18

2.6.1 Identifikasi Proses Bisnis SIMAK TQA Darussalam ....................... 18

2.6.2 Proses Bisnis Sebelum Sistem (As-Is / Manual) ............................... 20

2.6.3 Proses Bisnis Setelah Sistem (To-Be / Terkomputerisasi) ................ 23

2.7 Perancangan Sistem (UML) ................................................................. 27

2.7.1 Flowchart .......................................................................................... 27

2.7.2 Use Case Diagram ............................................................................ 30

2.7.3 Activity Diagram .............................................................................. 37

2.7.4 Sequence Diagram ............................................................................ 47

2.7.5 Entity Relationship Diagram (ERD) ................................................. 56

2.7.6 Class Diagram ................................................................................... 61

2.8 Rancangan Antarmuka (UI/UX Design) ............................................. 62

BAB III ............................................................................................................ 78

IMPLEMENTASI DAN PENGUJIAN ......................................................... 78

3.1 Tujuan Implementasi ............................................................................... 78

3.2 Pengujian Sistem ..................................................................................... 79

3.3 Dokumentasi Implementasi ................................................................... 105

BAB IV .......................................................................................................... 128

PENGUJIAN DAN EVALUASI SISTEM .................................................. 128

4.1 Test Case & Test Result ......................................................................... 128

4.2 User Acceptance Test (UAT)................................................................. 128

4.3 Evaluasi Sistem ..................................................................................... 128

4.4 Rencana Pengembangan Lanjutan ......................................................... 128

BAB V ............................................................................................................ 129

KESIMPULAN, SARAN, DAN PEMBELAJARAN ................................ 129

5.1 Kesimpulan ............................................................................................ 129

5.2 Saran ...................................................................................................... 129

---

v

---

## 1. General Project Information

| | |
|---|---|
| Project Title : | SIMAK TQA Darussalam (Sistem Informasi Manajemen Akademik TQA Darussalam) |
| Project Description : | SIMAK TQA Darussalam (Sistem Informasi Manajemen Akademik TQA Darussalam) adalah proyek pengembangan sistem informasi berbasis web yang bertujuan untuk membantu proses pengelolaan akademik dan administrasi di TQA Darussalam. Sistem ini dikembangkan untuk mengintegrasikan pengelolaan data akademik yang meliputi data santri, guru, kelas, kapasitas kelas, jadwal, kehadiran, nilai, dan subbab pembelajaran.<br><br>Project ini mencakup beberapa fungsi utama sebagai berikut:<br><br>1. Pengelolaan Data Akademik<br>• Pengelolaan data santri.<br>• Pengelolaan data guru.<br>• Pengelolaan data kelas dan kapasitas kelas.<br>• Pengelolaan jadwal pembelajaran dan pembagian guru.<br>• Pengelolaan data nilai dan subbab pembelajaran.<br><br>2. Pengelolaan Kehadiran Santri<br>• Menyediakan QR Code sebagai identitas setiap santri.<br>• QR Code dibuat dan dicetak oleh Admin.<br>• Guru melakukan absensi dengan memindai QR Code santri menggunakan kamera.<br>• Menyediakan pencatatan kehadiran secara manual apabila pemindaian QR Code tidak dapat dilakukan.<br>• Menyediakan data kehadiran yang dapat dilihat dan dicetak.<br><br>3. Pengelolaan Nilai dan Pembelajaran<br>• Guru dapat mengelola nilai santri.<br>• Guru dapat mengelola subbab pembelajaran.<br>• Guru dapat melihat jadwal mengajar.<br>• Data nilai dapat dilihat dan dicetak oleh Admin sebagai bagian dari laporan.<br><br>4. Pengelolaan dan Pelaporan Data<br>• Admin dapat mengelola data utama sistem.<br>• Admin dapat melihat dan mencetak laporan kehadiran.<br>• Admin dapat melihat dan mencetak data nilai.<br>• Guru dapat mencetak data kehadiran.<br>• Data yang tersedia dalam sistem digunakan untuk mendukung kebutuhan administrasi dan dokumentasi TQA.<br><br>5. Pengguna Sistem<br>Sistem memiliki dua pengguna utama:<br>• Admin, yang bertanggung jawab terhadap pengelolaan data utama, kelas, kapasitas kelas, jadwal, pembagian guru, QR Code santri, serta laporan kehadiran dan nilai.<br>• Guru, yang bertanggung jawab terhadap kegiatan pembelajaran, melihat jadwal mengajar, pencatatan kehadiran, pengelolaan nilai, dan pengelolaan subbab pembelajaran.<br><br>Santri tidak memiliki akun dan tidak melakukan login ke dalam sistem. Santri hanya menggunakan QR Code yang telah dicetak sebagai identitas dalam proses pencatatan kehadiran.<br><br>6. Hasil yang Diharapkan<br>Pengembangan SIMAK TQA Darussalam diharapkan dapat:<br>• Membantu pengelolaan data akademik secara lebih terstruktur.<br>• Mempermudah proses pencatatan kehadiran santri.<br>• Mempermudah Guru dalam mengelola nilai dan subbab pembelajaran.<br>• Mempermudah Admin dalam mengelola data santri, guru, kelas, kapasitas kelas, jadwal, dan QR Code.<br>• Menyediakan data kehadiran dan nilai yang dapat dicetak sebagai laporan.<br>• Mendukung proses administrasi akademik TQA melalui satu sistem berbasis web. |
| Client Name and Contact : | Pengurus TQA Darussalam |
| Client Organization : | TQA Darussalam |
| Does the organization have a previous information system? Yes / No | No (saat ini proses masih manual) |
| Is the organization ready to provide a PIC/Project Sponsor: Yes / No | Yes |
| Development Method : | Agile |

## 2. Role & Responsibilities

| Name | Role | Responsibilities |
|---|---|---|
| Maysa Suwandi Putri | Project Manager | • Mengelola keseluruhan project dan memastikan project berjalan sesuai scope, waktu, dan rencana yang telah ditentukan.<br>• Mengkoordinasikan pembagian tugas antaranggota tim.<br>• Memantau perkembangan project secara berkala.<br>• Mengelola risiko dan permasalahan yang muncul selama pengembangan sistem.<br>• Mengkoordinasikan komunikasi antara tim pengembang dan pihak TQA Darussalam. |
| Kasyfu Khabir | Quality Assurance | • Membuat rencana dan skenario pengujian sistem.<br>• Melakukan pengujian terhadap fitur-fitur SIMAK TQA Darussalam.<br>• Memastikan fitur Admin dan Guru berjalan sesuai requirement.<br>• Menguji proses absensi menggunakan QR Code dan absensi manual.<br>• Mendokumentasikan bug atau kesalahan yang ditemukan dan berkoordinasi dengan Programmer untuk perbaikannya. |
| Puspa Agustia & Ramzi Dzaki | Programmer | • Mengembangkan sistem berbasis web sesuai requirement yang telah ditentukan.<br>• Mengimplementasikan fitur pengelolaan data santri, guru, kelas, kapasitas kelas, jadwal, kehadiran, nilai, dan subbab pembelajaran.<br>• Mengimplementasikan proses pemindaian QR Code santri menggunakan kamera oleh Guru.<br>• Mengimplementasikan fitur absensi manual sebagai alternatif.<br>• Melakukan integrasi sistem dan memperbaiki bug berdasarkan hasil pengujian. |
| Welly Zahra | Requirement Analysis | • Mengidentifikasi dan menganalisis kebutuhan sistem berdasarkan kondisi dan kebutuhan TQA Darussalam.<br>• Mengidentifikasi kebutuhan Admin dan Guru sebagai pengguna sistem.<br>• Mendokumentasikan kebutuhan fungsional sistem.<br>• Menerjemahkan kebutuhan pengguna menjadi spesifikasi sistem.<br>• Memastikan requirement yang digunakan sesuai dengan kebutuhan project dan tidak menambahkan fitur di luar scope. |
| Welly Zahra | UI/UX | • Mendesain tampilan antarmuka SIMAK TQA Darussalam.<br>• Membuat rancangan halaman untuk Admin dan Guru sesuai kebutuhan masing-masing pengguna.<br>• Mendesain alur penggunaan fitur seperti pengelolaan data, jadwal, absensi QR Code, absensi manual, nilai, dan subbab pembelajaran.<br>• Membuat prototype atau mockup antarmuka sistem.<br>• Memastikan desain sistem mudah dipahami dan digunakan oleh Admin dan Guru. |
| Maysa Suwandi Putri | Documentation | • Menyusun dan mengelola dokumentasi project SIMAK TQA Darussalam.<br>• Mendokumentasikan hasil analisis kebutuhan, perancangan, pengembangan, dan pengujian sistem.<br>• Menyusun laporan project dan dokumen pendukung lainnya.<br>• Mengarsipkan hasil rapat, keputusan project, dan perubahan requirement.<br>• Menyusun dokumentasi penggunaan sistem sebagai panduan bagi Admin dan Guru. |

## 3. Success Metrics

| Goal | How Will We Measure? |
|---|---|
| Pengelolaan data akademik lebih terstruktur | Keberhasilan diukur dari tersedianya pengelolaan data santri, guru, kelas, kapasitas kelas, jadwal, kehadiran, nilai, dan subbab pembelajaran dalam satu sistem. |
| Mempermudah proses pencatatan kehadiran santri | Keberhasilan diukur dari tersedianya fitur pemindaian QR Code menggunakan kamera oleh Guru serta tersedianya absensi manual apabila QR Code tidak dapat dipindai. |
| Mempermudah pengelolaan jadwal pembelajaran | Keberhasilan diukur dari kemampuan Admin membuat dan mengelola jadwal serta melakukan pembagian Guru, dan Guru dapat melihat jadwal mengajarnya melalui sistem. |
| Mempermudah pengelolaan nilai santri | Keberhasilan diukur dari kemampuan Guru menginput dan mengelola nilai santri serta tersedianya data nilai yang dapat dilihat dan dicetak oleh Admin. |
| Mendukung pengelolaan subbab pembelajaran | Keberhasilan diukur dari kemampuan Guru dalam menambahkan dan mengelola subbab pembelajaran melalui sistem. |
| Mendukung pembuatan laporan akademik | Keberhasilan diukur dari tersedianya data kehadiran dan nilai yang dapat dilihat dan dicetak sesuai hak akses Admin dan Guru. |
| Mendukung pengelolaan QR Code santri | Keberhasilan diukur dari kemampuan Admin membuat dan mencetak QR Code untuk setiap santri yang dapat digunakan dalam proses absensi. |
| Sistem dapat digunakan sesuai hak akses pengguna | Keberhasilan diukur dari tersedianya akses yang sesuai bagi Admin dan Guru, sedangkan Santri tidak memiliki akun dan tidak melakukan login ke dalam sistem. |

## 4. Initial Scope of the Project

### In-Scope

**Manajemen Data Santri**
- Mengelola data santri yang digunakan dalam kegiatan akademik TQA.
- Menyediakan pembuatan dan pencetakan QR Code untuk setiap santri.
- Menjadikan QR Code sebagai identitas santri dalam proses pencatatan kehadiran.

**Manajemen Data Guru**
- Mengelola data guru yang terlibat dalam kegiatan pembelajaran.
- Menyediakan data guru untuk kebutuhan pembagian dan pengelolaan jadwal mengajar.

**Manajemen Kelas dan Kapasitas**
- Mengelola data kelas yang digunakan dalam kegiatan pembelajaran.
- Menentukan dan mengelola kapasitas setiap kelas.
- Menyediakan data kelas sebagai bagian dari pengelolaan kegiatan akademik.

**Manajemen Jadwal Pembelajaran**
- Mengelola jadwal pembelajaran sesuai dengan kelas dan guru yang ditugaskan.
- Menyediakan pembagian guru pada jadwal pembelajaran.
- Menampilkan jadwal mengajar yang dapat dilihat oleh Guru.

**Manajemen Kehadiran Santri**
- Melakukan pencatatan kehadiran santri melalui pemindaian QR Code menggunakan kamera oleh Guru.
- Menyediakan pencatatan kehadiran secara manual apabila QR Code tidak dapat dipindai.
- Menyediakan data kehadiran yang dapat dilihat dan dicetak sesuai kebutuhan.

**Manajemen Nilai Santri**
- Menyediakan fitur bagi Guru untuk menginput dan mengelola nilai santri.
- Menyimpan data nilai santri dalam sistem.
- Menyediakan data nilai yang dapat dilihat dan dicetak oleh Admin.

**Manajemen Subbab Pembelajaran**
- Menyediakan fitur bagi Guru untuk mengelola subbab pembelajaran.
- Menyimpan data subbab pembelajaran yang digunakan dalam kegiatan pembelajaran.

**Laporan dan Pencetakan**
- Menyediakan pencetakan laporan kehadiran santri oleh Admin.
- Menyediakan pencetakan data nilai oleh Admin.
- Menyediakan pencetakan data kehadiran oleh Guru.

**Manajemen Pengguna dan Hak Akses**
- Mendukung dua pengguna sistem, yaitu Admin dan Guru.
- Menyediakan hak akses sesuai dengan tugas dan tanggung jawab masing-masing pengguna.
- Santri tidak termasuk pengguna sistem dan tidak memiliki akun atau akses login.

### Out of Scope

- **Aplikasi Mobile Native** — Pengembangan aplikasi mobile native Android atau iOS tidak termasuk dalam ruang lingkup proyek. Sistem dikembangkan dalam bentuk sistem informasi berbasis web.
- **Akun dan Login Santri** — Pembuatan akun, login, dan halaman khusus untuk Santri tidak termasuk dalam ruang lingkup sistem. Santri hanya menggunakan QR Code yang telah dicetak sebagai identitas untuk proses absensi.
- **E-Learning dan Pembelajaran Online** — Fitur pembelajaran online seperti penyediaan materi digital, video pembelajaran, tugas online, ujian online, atau pembelajaran jarak jauh tidak termasuk dalam ruang lingkup proyek.
- **Komunikasi dan Percakapan Online** — Fitur chat atau komunikasi langsung antara Admin,dan Guru tidak termasuk dalam pengembangan sistem.
- **Integrasi dengan Sistem Eksternal** — Integrasi dengan sistem informasi atau aplikasi eksternal di luar kebutuhan TQA Darussalam tidak termasuk dalam ruang lingkup proyek.
- **Sistem Keuangan** — Pengelolaan pembayaran, keuangan, honor Guru, maupun pencatatan transaksi keuangan TQA tidak termasuk dalam sistem.
- **Fitur di Luar Kebutuhan Akademik** — Fitur lain yang tidak berkaitan dengan pengelolaan data santri, guru, kelas, kapasitas kelas, jadwal, kehadiran, nilai, subbab pembelajaran, QR Code, dan laporan tidak termasuk dalam ruang lingkup awal proyek.

## 5. Technology Used

| | |
|---|---|
| Frontend : | HTML, CSS, JavaScript, Bootstrap |
| Backend : | Laravel (PHP) |
| Database : | MySQL |
| UI/UX : | Figma |
| Version Control : | Git & GitHub |
| Deployment Target : | Web Browser / Web Server |

## 6. Deliverables

| Month | Event |
|---|---|
| September 2026 | • Kick-off project dan finalisasi Project Charter.<br>• Pengumpulan dan analisis kebutuhan sistem SIMAK TQA Darussalam.<br>• Identifikasi role Admin dan Guru serta hak akses masing-masing.<br>• Finalisasi kebutuhan data santri, guru, kelas, jadwal, kehadiran, nilai, dan subbab pembelajaran. |
| Oktober 2026 | • Perancangan arsitektur sistem dan database.<br>• Perancangan UML meliputi Use Case Diagram, Activity Diagram, Class Diagram, dan Sequence Diagram.<br>• Perancangan UI/UX sistem Admin dan Guru. |
| November 2026 | • Pengembangan modul Kelola User untuk data Santri, Guru, dan Admin serta QR/Barcode santri.<br>• Pengembangan modul kelas, kapasitas, jadwal, dan pembagian guru<br>• Pengembangan modul mata pelajaran dan subbab pembelajaran.<br>• Pengembangan fitur absensi menggunakan QR/Barcode dan absensi manual.<br>• Pengembangan modul pengelolaan nilai santri.<br>• Pengembangan halaman laporan kehadiran dan nilai.<br>• Integrasi fungsi utama sistem. |
| Desember 2026 | • Pengujian fungsional sistem.<br>• Perbaikan bug dan penyempurnaan sistem.<br>• Pengujian penggunaan oleh Admin dan Guru.<br>• Finalisasi UI/UX dan sistem<br>• Penyusunan laporan akhir proyek.<br>• Finalisasi dan dokumentasi sistem. |

## 7. Milestones

| Dates | Event |
|---|---|
| 25 September 2026 | Kick-off & Identifikasi Kebutuhan<br>Output :<br>Project Charter, masalah utama, stakeholder, kebutuhan awal. |
| 30 September 2026 | Analisis Kebutuhan<br>Output :<br>Requirement, proses bisnis As-Is/To-Be, prioritas fitur. |
| 10 Oktober 2026 | Perancangan Sistem Output :<br>UML, ERD, database, wireframe/prototype UI/UX. |
| 31 Oktober 2026 | Pengembangan Sistem Output :<br>Fitur inti selesai dan terintegrasi, termasuk modul scan barcode untuk absensi santri. |
| 20 November 2026 | Testing & Perbaikan<br>Output :<br>Test case untuk login, CRUD data, scan barcode, pencatatan absensi, nilai, dan laporan, hasil testing dan bug fixing. |
| 30 November 2026 | UAT & Evaluasi<br>Output :<br>Feedback pengguna dan perbaikan final. |
| 10 - 18 Desember 2026 | Deployment & Closing<br>Output :<br>Demo, serah terima, user guide, dan laporan akhir. |

## 8. Anggaran Proyek

| Kategori | Rincian | Perkiraan Biaya |
|---|---|---|
| Analisis & Desain | Analisis kebutuhan dan UI/UX sederhana | Rp500.000 |
| Pengembangan Sistem | Coding frontend, backend, dan database | Rp1.500.000 |
| Infrastruktur | Hosting/domain bila diperlukan | Rp500.000 |
| Testing & QA | Testing internal dan perbaikan bug | Rp0 |
| Dokumentasi | Laporan dan user guide | Rp200.000 |
| Pelatihan Pengguna | Pelatihan singkat pengguna utama | Rp300.000 |
| Total | | Rp3.000.000 |

## 9. Risks & Issues

| Potential Risk | Perceived Impact | Mitigation Strategy |
|---|---|---|
| Perubahan kebutuhan sistem selama proses pengembangan | Dapat menyebabkan perubahan pekerjaan dan keterlambatan penyelesaian proyek. | Melakukan konfirmasi kebutuhan dengan pihak TQA dan mendokumentasikan setiap perubahan kebutuhan sebelum diterapkan. |
| Data santri, guru, kelas, dan jadwal belum lengkap | Dapat menghambat proses pengembangan dan pengujian sistem. | Melakukan pengumpulan dan pemeriksaan data yang dibutuhkan sebelum proses pengembangan dan pengujian. |
| QR Code santri tidak dapat dipindai | Proses pencatatan kehadiran menggunakan QR Code dapat terganggu. | Menyediakan alternatif absensi manual apabila QR Code tidak dapat dipindai. |
| Kesalahan pencatatan kehadiran | Data kehadiran dapat menjadi tidak sesuai dengan kondisi sebenarnya. | Melakukan pengujian proses pemindaian QR Code dan menyediakan validasi serta absensi manual. |
| Kesalahan input data nilai | Data nilai santri dapat menjadi tidak sesuai. | Melakukan validasi input dan pemeriksaan data nilai sebelum digunakan sebagai laporan. |
| Keterlambatan pengerjaan tugas anggota tim | Dapat menyebabkan beberapa bagian proyek mengalami keterlambatan. | Membagi tugas dan tanggung jawab dengan jelas serta melakukan pemantauan progres secara berkala. |
| Terjadi kesalahan atau bug pada sistem | Fitur sistem dapat tidak berjalan sesuai kebutuhan pengguna. | Melakukan pengujian setiap fitur, mencatat kesalahan yang ditemukan, dan melakukan perbaikan sebelum sistem digunakan. |
| Kendala perangkat atau kamera saat absensi | Guru dapat mengalami kesulitan melakukan pemindaian QR Code. | Melakukan pengujian sistem menggunakan perangkat yang digunakan untuk proses absensi dan menyediakan absensi manual sebagai alternatif. |
| Kehilangan atau kerusakan data | Data akademik seperti data santri, kehadiran, dan nilai dapat hilang. | Melakukan pencadangan data secara berkala dan memastikan data tersimpan dengan baik. |

## 10. Approval

Kami menyatakan bahwa informasi di atas benar dan siap melaksanakan proyek ini sesuai dengan rencana.

Padang, 02 Oktober 2026

| Client | Project Manager |
|---|---|
| | Maysa Suwandi Putri |
| | NIM.2417020047 |

---

# BAB I

# PENDAHULUAN

## 1.1 Latar Belakang

[TIDAK TERBACA]

Gambar 1.1 Masjid Darussalam, Kelurahan Mata Air, Kecamatan Padang Selatan, Kota Padang

TQA Darussalam merupakan lembaga pendidikan yang berperan dalam memberikan pembelajaran keagamaan kepada santri. Dalam pelaksanaan kegiatan belajar mengajar, terdapat berbagai aktivitas yang perlu dikelola dengan baik, seperti pendataan santri dan guru, pengelolaan kelas, penyusunan jadwal pelajaran, pencatatan kehadiran, pencatatan nilai, serta pengelolaan materi atau subbab pelajaran. Pengelolaan data dan kegiatan tersebut membutuhkan sistem yang terorganisir agar proses administrasi dan pembelajaran dapat berjalan secara efektif.

Dalam proses pelaksanaannya, pengelolaan absensi santri menjadi salah satu kegiatan penting karena data kehadiran dapat digunakan sebagai informasi untuk memantau kedisiplinan dan keaktifan santri dalam mengikuti pembelajaran. Apabila proses pencatatan absensi masih dilakukan secara manual, proses tersebut dapat membutuhkan waktu dan berisiko menimbulkan kesalahan dalam pencatatan maupun rekapitulasi data. Selain itu, pengelolaan nilai, jadwal, kelas, guru yang mengajar, serta data santri yang dilakukan secara terpisah dapat menyulitkan pengelola dalam memperoleh informasi yang dibutuhkan secara cepat dan terstruktur.

Berdasarkan kondisi tersebut, diperlukan suatu sistem informasi yang dapat mengintegrasikan proses pengelolaan data dan kegiatan akademik di TQA Darussalam dalam satu sistem. Sistem yang dirancang berbasis web sehingga dapat digunakan oleh pihak yang memiliki hak akses sesuai dengan perannya. Dalam sistem ini terdapat dua pengguna utama, yaitu admin dan guru. Admin memiliki hak akses untuk mengelola data santri, guru, kelas, kapasitas santri, jadwal, serta QR Code masing-masing santri. Sementara itu, guru dapat menggunakan sistem untuk melakukan absensi melalui pemindaian QR Code menggunakan kamera pada telepon seluler, melakukan absensi secara manual apabila diperlukan, menginput nilai santri, mengelola subbab pelajaran, melihat jadwal mengajar, serta mencetak laporan absensi.

Untuk mendukung proses absensi, setiap santri diberikan QR Code yang berbeda dan dicetak sebagai identitas absensi. Santri tidak perlu memiliki akun atau melakukan login ke dalam sistem. QR Code tersebut cukup dibawa oleh santri dan ditunjukkan kepada guru ketika proses absensi berlangsung. Guru kemudian melakukan pemindaian menggunakan kamera telepon seluler melalui sistem. Data santri yang teridentifikasi dari QR Code akan digunakan oleh sistem untuk mencatat kehadiran sesuai dengan jadwal dan mata pelajaran yang sedang berlangsung. Selain pemindaian QR Code, guru juga diberikan pilihan untuk melakukan absensi secara manual apabila terdapat kendala dalam proses pemindaian.

Dengan adanya sistem informasi berbasis web ini, proses pengelolaan data di TQA Darussalam diharapkan menjadi lebih terstruktur dan terintegrasi. Sistem dapat membantu admin dalam mengelola data dan administrasi, serta membantu guru dalam melaksanakan proses absensi, penginputan nilai, pengelolaan subbab pelajaran, dan pencetakan laporan. Dengan demikian, sistem ini dirancang sebagai sarana untuk mendukung pengelolaan kegiatan pembelajaran dan administrasi TQA Darussalam agar lebih efektif, terorganisir, dan mudah dalam pengelolaan maupun penyajian informasi.

## 1.2 Rumusan Masalah

Berdasarkan latar belakang yang telah diuraikan, rumusan masalah dalam proyek perancangan

1. Bagaimana merancang dan membangun sistem informasi manajemen TQA Darussalam berbasis web yang dapat mengelola data santri, guru, kelas, dan jadwal secara terintegrasi?
2. Bagaimana menerapkan QR Code sebagai identitas santri untuk mempermudah proses pencatatan absensi oleh guru melalui kamera ?
3. Bagaimana menyediakan fitur absensi manual sebagai alternatif apabila proses pemindaian QR Code mengalami kendala?
4. Bagaimana menyediakan sistem yang dapat membantu guru dalam mengelola nilai santri dan subbab pelajaran serta melihat jadwal mengajar?
5. Bagaimana menyediakan fitur bagi admin untuk mengelola data santri, guru, kelas, kapasitas santri, jadwal, dan QR Code santri?
6. Bagaimana menyediakan laporan yang dapat dicetak, khususnya laporan absensi dan nilai santri, melalui sistem?

## 1.3 Tujuan Proyek

Berdasarkan rumusan masalah yang telah ditentukan, tujuan dari pengembangan sistem ini adalah:

1. Merancang dan membangun Sistem Informasi Manajemen TQA Darussalam berbasis web yang dapat mengintegrasikan pengelolaan data santri, guru, kelas, dan jadwal.
2. Menerapkan QR Code sebagai identitas setiap santri untuk mendukung proses pencatatan absensi yang dilakukan oleh guru melalui kamera telepon seluler.
3. Menyediakan fitur absensi manual sebagai alternatif bagi guru apabila proses pemindaian QR Code mengalami kendala.
4. Menyediakan fitur pengelolaan nilai dan subbab pelajaran yang dapat digunakan oleh guru dalam mendukung kegiatan pembelajaran.
5. Menyediakan fitur pengelolaan administrasi bagi admin, meliputi data santri, guru, kelas, kapasitas santri, jadwal, serta QR Code santri.
6. Menyediakan fitur pencetakan laporan absensi dan nilai sehingga informasi dapat digunakan dalam bentuk laporan yang lebih terstruktur.

## 1.4 Manfaat Proyek

1. Bagi TQA Darussalam
   - Membantu mengintegrasikan pengelolaan data santri, guru, kelas, jadwal, absensi, dan nilai dalam satu sistem berbasis web.
   - Mempermudah proses administrasi dan pengelolaan data sehingga informasi dapat dikelola secara lebih terstruktur.
   - Mengurangi ketergantungan terhadap pencatatan dan pengelolaan data secara manual.
   - Mempermudah penyimpanan dan pencarian data absensi serta nilai santri ketika dibutuhkan.

2. Bagi Admin TQA Darussalam
   - Mempermudah pengelolaan data santri, guru, kelas, kapasitas santri, dan jadwal dalam satu sistem.
   - Mempermudah pembuatan dan pencetakan QR Code masing-masing santri sebagai identitas untuk proses absensi.
   - Mempermudah pengelolaan jadwal dan penentuan guru yang mengajar pada setiap kelas.
   - Mempermudah pembuatan dan pencetakan laporan absensi dan nilai santri.

3. Bagi Guru
   - Mempermudah proses pencatatan kehadiran santri melalui pemindaian QR Code menggunakan kamera telepon seluler.
   - Menyediakan alternatif absensi manual apabila pemindaian QR Code mengalami kendala.
   - Mempermudah guru dalam menginput dan mengelola nilai santri.
   - Mempermudah guru dalam mengelola subbab pelajaran dan melihat jadwal mengajar.
   - Membantu guru dalam memperoleh dan mencetak data absensi santri secara lebih terstruktur.

4. Bagi Santri
   - Mempermudah proses absensi karena santri cukup membawa QR Code yang telah dicetak tanpa perlu memiliki akun atau melakukan login ke sistem.
   - QR Code dapat digunakan sebagai identitas santri dalam proses pencatatan kehadiran.
   - Mengurangi kebutuhan santri untuk melakukan pencatatan absensi secara manual.

5. Bagi Tim Pembuat dan Pengembang Proyek
   - Memberikan pengalaman langsung dalam proses analisis kebutuhan, perancangan, pengembangan, dan implementasi sistem informasi berbasis web.
   - Meningkatkan kemampuan teknis dalam bidang pemrograman, manajemen basis data, penerapan QR Code, serta perancangan antarmuka pengguna (UI/UX).
   - Mengasah kemampuan dalam merancang sistem berdasarkan kebutuhan pengguna dan permasalahan pada lingkungan nyata.
   - Meningkatkan kemampuan bekerja secara kolaboratif dan profesional dalam menyelesaikan proyek sistem informasi.
   - Menambah pengalaman dan portofolio dalam penerapan teknologi informasi untuk mendukung pengelolaan administrasi dan kegiatan pembelajaran di lembaga pendidikan.

# BAB II

# ANALISIS KEBUTUHAN DAN PERANCANGAN SISTEM

## 2.1 Latar Belakang

Proses pengelolaan data akademik di TQA Darussalam membutuhkan pengelolaan data yang terstruktur agar data santri, guru, kelas, jadwal, kehadiran, dan nilai dapat dikelola dengan baik. Dalam pelaksanaan kegiatan akademik, proses tersebut membutuhkan pencatatan dan pengelolaan data yang dapat mendukung kegiatan pembelajaran serta kebutuhan administrasi TQA.

Pengelolaan data akademik yang meliputi data santri, guru, kelas, kapasitas kelas, jadwal, kehadiran, nilai, dan subbab pembelajaran perlu dikelola secara terintegrasi. Selain itu, proses pencatatan kehadiran santri membutuhkan mekanisme yang praktis karena setiap santri memiliki identitas yang dapat digunakan dalam proses absensi.

Oleh karena itu, dibutuhkan SIMAK TQA Darussalam (Sistem Informasi Manajemen Akademik TQA Darussalam) yang mampu:

- Mengelola data santri, guru, kelas, dan kapasitas kelas secara terstruktur.
- Mengelola jadwal pembelajaran serta pembagian guru.
- Menyediakan QR Code yang dapat dicetak untuk setiap santri sebagai identitas absensi.
- Mendukung pencatatan kehadiran santri melalui pemindaian QR Code menggunakan kamera oleh Guru.
- Menyediakan absensi manual sebagai alternatif apabila QR Code tidak dapat dipindai.
- Mendukung Guru dalam mengelola nilai santri dan subbab pembelajaran.
- Menyediakan akses bagi Guru untuk melihat jadwal mengajar.
- Menyediakan data kehadiran dan nilai yang dapat dilihat dan dicetak sebagai laporan.
- Menerapkan hak akses sesuai dengan pengguna sistem, yaitu Admin dan Guru, sedangkan Santri tidak memiliki akun dan tidak melakukan login.

## 2.2 Tujuan Sistem

Pengembangan SIMAK TQA Darussalam bertujuan untuk:

- Meningkatkan keteraturan dalam pengelolaan data akademik TQA yang meliputi data santri, guru, kelas, kapasitas kelas, jadwal, kehadiran, nilai, dan subbab pembelajaran.
- Mempermudah Admin dalam mengelola data santri, guru, kelas, kapasitas kelas, jadwal, pembagian guru, serta QR Code santri.
- Mempermudah Guru dalam melihat jadwal mengajar dan mendukung kegiatan pembelajaran melalui sistem.
- Mempermudah proses pencatatan kehadiran santri dengan menggunakan QR Code yang dipindai melalui kamera oleh Guru.
- Menyediakan alternatif pencatatan kehadiran secara manual apabila proses pemindaian QR Code tidak dapat dilakukan.
- Mempermudah Guru dalam mengelola nilai santri dan subbab pembelajaran.
- Menyediakan data kehadiran dan nilai yang dapat dilihat serta dicetak untuk kebutuhan administrasi dan pelaporan.
- Menerapkan pengelolaan akses sistem berdasarkan pengguna, yaitu Admin dan Guru, sehingga setiap pengguna dapat menjalankan fungsi sesuai dengan tanggung jawabnya.

## 2.3 Metode Pengembangan Sistem

Metode pengembangan Agile merupakan pendekatan dalam pengembangan perangkat lunak yang menekankan proses pengembangan secara bertahap, iteratif, dan fleksibel terhadap perubahan kebutuhan. Dalam pengembangan SIMAK TQA Darussalam (Sistem Informasi Manajemen Akademik TQA Darussalam), metode ini dipilih karena kemampuannya dalam mendukung proses pengembangan yang dapat menyesuaikan kebutuhan pengguna serta memungkinkan adanya evaluasi dan perbaikan selama proses pengembangan sistem.

### a. Pengertian Agile

Dalam konteks pengembangan sistem ini, Agile didefinisikan sebagai pendekatan pengembangan perangkat lunak yang dilakukan secara iteratif dan bertahap dengan melibatkan proses evaluasi serta perbaikan secara berkelanjutan. Agile memungkinkan pengembang untuk mengembangkan sistem berdasarkan kebutuhan yang telah ditentukan dan melakukan penyesuaian apabila ditemukan perubahan atau kekurangan selama proses pengembangan.

Pada pengembangan SIMAK TQA Darussalam, pendekatan Agile digunakan untuk mengembangkan berbagai kebutuhan sistem, seperti pengelolaan data santri, guru, kelas, kapasitas kelas, jadwal, kehadiran, nilai, dan subbab pembelajaran. Pendekatan ini juga memungkinkan pengguna, khususnya Admin dan Guru, memberikan masukan terhadap fungsi sistem yang dikembangkan.

### b. Langkah-langkah Pengembangan Agile

Proses pengembangan sistem ini dilakukan melalui siklus berulang (iteratif) yang terdiri dari enam tahapan utama:

1. **Pengumpulan Kebutuhan:** Tahap awal dilakukan dengan mengidentifikasi kebutuhan sistem berdasarkan proses pengelolaan akademik di TQA Darussalam. Kebutuhan yang dikumpulkan meliputi pengelolaan data santri, data guru, kelas, kapasitas kelas, jadwal, kehadiran, nilai, subbab pembelajaran, serta kebutuhan QR Code santri untuk proses absensi.
2. **Perencanaan Pengembangan:** Setelah kebutuhan dikumpulkan, dilakukan perencanaan terhadap fungsi sistem yang akan dikembangkan berdasarkan prioritas kebutuhan. Perencanaan mencakup pembagian kebutuhan seperti pengelolaan data santri dan guru, pengelolaan kelas dan jadwal, proses absensi menggunakan QR Code dan secara manual, pengelolaan nilai dan subbab pembelajaran, serta pencetakan data kehadiran dan nilai.
3. **Perancangan Sistem:** Pada tahap ini dilakukan perancangan awal sistem berdasarkan kebutuhan yang telah ditentukan. Perancangan mencakup struktur sistem, alur proses, basis data, serta antarmuka yang akan digunakan oleh Admin dan Guru. Rancangan juga mencakup proses pemindaian QR Code menggunakan kamera untuk pencatatan kehadiran santri dan proses absensi manual sebagai alternatif apabila pemindaian tidak dapat dilakukan.
4. **Mengodekan Sistem:** Setelah rancangan sistem ditentukan, pengembang melanjutkan ke tahap teknis dengan melakukan proses pengkodean sistem. Pengkodean dilakukan untuk membangun fungsi-fungsi yang telah dirancang, seperti login pengguna, pengelolaan data santri dan guru, pengelolaan kelas dan jadwal, QR Code, absensi, nilai, subbab pembelajaran, serta pencetakan data.
5. **Menguji Sistem:** Sistem yang telah dibangun selanjutnya melalui proses pengujian untuk memastikan setiap fungsi dapat berjalan sesuai dengan kebutuhan. Pengujian mencakup fungsi login, pengelolaan data, pengelolaan jadwal, pemindaian QR Code, absensi manual, pengelolaan nilai, pengelolaan subbab pembelajaran, serta pencetakan data kehadiran dan nilai.
6. **Evaluasi dan Perbaikan Sistem:** Tahap akhir dilakukan dengan mengevaluasi sistem secara menyeluruh berdasarkan hasil pengujian dan masukan pengguna. Apabila ditemukan kesalahan atau fungsi yang belum sesuai dengan kebutuhan, dilakukan perbaikan terhadap sistem. Proses evaluasi dan perbaikan dapat dilakukan secara berulang hingga sistem memenuhi kebutuhan Admin dan Guru dalam pengelolaan akademik TQA Darussalam.

## 2.4 Analisis Kebutuhan Sistem

Berdasarkan hasil analisis terhadap kebutuhan pengelolaan akademik di TQA Darussalam, sistem yang dikembangkan harus mampu mendukung proses pengelolaan data akademik secara terstruktur. Kebutuhan sistem dibagi menjadi kebutuhan fungsional dan kebutuhan non-fungsional.

### 2.4.1 Kebutuhan Fungsional

#### a) Manajemen Pengguna dan Hak Akses (User & Role Management)

Sistem harus mampu mengatur akses pengguna berdasarkan peran, yaitu Admin dan Guru. Masing-masing pengguna memiliki hak akses yang berbeda sesuai dengan tanggung jawabnya dalam sistem. Admin memiliki akses untuk mengelola data utama dan laporan, sedangkan Guru memiliki akses untuk mengelola kegiatan pembelajaran, kehadiran, nilai, dan subbab pembelajaran. Santri tidak memiliki akun dan tidak melakukan login ke dalam sistem.

#### b) Manajemen Data Santri (Student Management)

Sistem harus mampu mengelola data santri yang digunakan dalam proses akademik. Admin dapat menambah, melihat, mengubah, dan mengelola data santri. Sistem juga harus menyediakan proses pembuatan dan pencetakan QR Code untuk setiap santri yang digunakan sebagai identitas dalam proses pencatatan kehadiran.

#### c) Manajemen Data Guru (Teacher Management)

Sistem harus mampu mengelola data guru yang terlibat dalam kegiatan pembelajaran. Admin dapat menambah, melihat, mengubah, dan mengelola data guru. Data guru digunakan dalam proses pembagian guru dan penyusunan jadwal mengajar.

#### d) Manajemen Kelas dan Kapasitas Kelas (Class Management)

Sistem harus mampu mengelola data kelas yang digunakan dalam kegiatan pembelajaran. Admin dapat mengatur data kelas serta menentukan dan mengelola kapasitas setiap kelas agar pembagian santri dalam kegiatan pembelajaran dapat dikelola sesuai dengan kebutuhan.

#### e) Manajemen Jadwal Pembelajaran (Schedule Management)

Sistem harus mampu mengelola jadwal pembelajaran berdasarkan kelas dan guru yang ditugaskan. Admin dapat membuat dan mengatur jadwal serta melakukan pembagian guru pada jadwal pembelajaran. Guru dapat melihat jadwal mengajar yang telah ditentukan melalui sistem.

#### f) Manajemen Kehadiran Santri (Attendance Management)

Sistem harus mampu mendukung proses pencatatan kehadiran santri dengan menggunakan QR Code. Guru dapat memindai QR Code santri menggunakan kamera untuk mencatat kehadiran. Apabila pemindaian QR Code tidak dapat dilakukan, sistem menyediakan alternatif pencatatan kehadiran secara manual. Data kehadiran dapat dilihat dan dicetak sesuai kebutuhan.

#### g) Manajemen Nilai dan Subbab Pembelajaran (Grade & Learning Management)

Sistem harus mampu mendukung pengelolaan nilai dan subbab pembelajaran. Guru dapat menginput dan mengelola nilai santri serta membuat dan mengelola subbab pembelajaran. Admin dapat melihat dan mencetak data nilai santri sebagai bagian dari laporan akademik.

#### h) Pelaporan dan Pencetakan Data (Reporting & Printing)

Sistem harus mampu menyediakan data yang dapat dicetak untuk mendukung kebutuhan administrasi akademik. Admin dapat mencetak data kehadiran dan nilai, sedangkan Guru dapat mencetak data kehadiran santri. Data yang dicetak berasal dari data yang telah tersimpan di dalam sistem.

### 2.4.2 Kebutuhan Non-Fungsional

#### a) Keamanan (Security)

Sistem harus memiliki mekanisme login dan hak akses berdasarkan peran pengguna untuk membatasi akses terhadap fungsi sistem. Admin dan Guru hanya dapat mengakses fitur yang sesuai dengan hak akses masing-masing. Data akademik yang tersimpan dalam sistem juga harus dijaga agar tidak dapat diakses oleh pengguna yang tidak memiliki hak akses.

#### b) Kinerja (Performance)

Sistem harus mampu menjalankan proses pengelolaan data, pencatatan kehadiran, penginputan nilai, dan pencetakan data dengan baik sehingga dapat mendukung kegiatan Admin dan Guru dalam menjalankan aktivitas akademik.

#### c) Keandalan (Reliability)

Sistem harus mampu menyimpan data yang telah dimasukkan oleh pengguna dengan baik dan dapat digunakan kembali ketika dibutuhkan. Proses pencatatan kehadiran melalui QR Code maupun secara manual harus dapat menghasilkan data kehadiran yang sesuai dengan proses yang dilakukan.

#### d) Kegunaan (Usability)

Antarmuka sistem harus dirancang agar mudah dipahami dan digunakan oleh Admin dan Guru. Menu dan navigasi sistem harus disusun secara sederhana dan jelas sehingga pengguna dapat menjalankan fungsi seperti pengelolaan data, jadwal, kehadiran, nilai, dan subbab pembelajaran dengan mudah.

#### e) Pemeliharaan (Maintainability)

Sistem harus dikembangkan dengan struktur yang memungkinkan dilakukannya pemeliharaan dan perbaikan apabila ditemukan kesalahan atau kebutuhan penyesuaian. Dokumentasi sistem juga perlu disediakan untuk membantu proses pemeliharaan dan pengembangan sistem di kemudian hari.

## 2.5 Analisis Pengguna dan Organisasi

### 2.5.1 Profil Organisasi

Ta'limul Qur'an Lil Aulad (TQA) Darussalam merupakan lembaga pendidikan keagamaan yang berada di lingkungan Masjid Darussalam, Kelurahan Mata Air, Kecamatan Padang Selatan, Kota Padang. TQA merupakan bagian dari program Pemerintah Kota Padang yang berkaitan dengan Smart Surau, yaitu program yang mendukung penguatan fungsi masjid dalam kegiatan pendidikan dan pembinaan keagamaan masyarakat.

TQA Darussalam berdiri pada 18 Juli dan menjadi salah satu wadah pendidikan Al-Qur'an bagi anak-anak dan remaja di lingkungan sekitar Masjid Darussalam. Peserta didik atau santri TQA Darussalam merupakan siswa Sekolah Menengah Pertama (SMP). Kegiatan pembelajaran diarahkan untuk meningkatkan kemampuan membaca dan memahami Al-Qur'an serta mengembangkan kemampuan keagamaan santri.

Sistem pembelajaran di TQA Darussalam memiliki karakteristik yang berbeda dengan sekolah formal. Pembagian santri tidak berdasarkan tingkat kelas seperti kelas 1, 2, atau 3, tetapi berdasarkan tingkat kemampuan membaca dan memahami Al-Qur'an. Tingkatan tersebut terdiri dari:

1. Mubtadi' – tingkat santri yang masih membutuhkan pembinaan dasar atau belum mahir.
2. Mutawassit – tingkat santri dengan kemampuan sedang.
3. Mutqin – tingkat santri yang sudah memiliki kemampuan lebih mahir.

Kegiatan pembelajaran juga disesuaikan dengan jenis materi yang diberikan. Jadwal pembelajaran tidak selalu menggunakan materi yang sama setiap harinya. Sebagai contoh, kegiatan dapat berupa tahsin pada hari Kamis, tahfidz pada hari Jumat, dan tafsir pada hari Sabtu. Dengan demikian, kegiatan belajar disesuaikan dengan materi dan kebutuhan pembelajaran santri.

Materi pembelajaran di TQA Darussalam meliputi tahsin, tahfidz, dan tafsir, serta kegiatan pembinaan keagamaan lainnya. Proses pembelajaran dilaksanakan oleh guru-guru yang bertugas membimbing santri sesuai dengan kegiatan dan kemampuan masing-masing.

Pada tahap akhir proyek, sistem diserahterimakan kepada pihak mitra TQA Darussalam di lingkungan Masjid Darussalam. Dokumentasi serah terima sistem ditampilkan pada gambar berikut.

[TIDAK TERBACA]

Gambar 2.1 Serah terima sistem SIMAK TQA Darussalam kepada pihak mitra

### 2.5.2 Analisis Pengguna

Analisis pengguna dilakukan untuk mengidentifikasi pihak-pihak yang menggunakan Sistem Informasi Manajemen Akademik TQA Darussalam serta menentukan hak akses dan tanggung jawab masing-masing pengguna. Berdasarkan hasil analisis kebutuhan, sistem memiliki dua jenis pengguna utama, yaitu Admin dan Guru. Sementara itu, Santri tidak termasuk pengguna sistem karena tidak memiliki akun dan tidak melakukan login.

#### Tabel Analisis Pengguna

| Jenis Pengguna | Deskripsi Peran | Tugas / Fitur Utama |
|---|---|---|
| Admin | Pengguna yang bertanggung jawab terhadap pengelolaan data utama dan administrasi akademik TQA melalui sistem. | • Login ke sistem.<br>• Mengelola data santri, guru, dan admin.<br>• Membuat, mengelola, dan mencetak QR/Barcode santri.<br>• Mengelola kelas dan menentukan kapasitas santri.<br>• Membuat jadwal pembelajaran.<br>• Menentukan guru yang mengajar.<br>• Melihat jadwal.<br>• Mencetak laporan nilai dan absensi.<br>• Logout. |
| Guru | Pengguna yang bertanggung jawab terhadap kegiatan pembelajaran, kehadiran, nilai, dan subbab pelajaran santri. | • Login ke sistem.<br>• Melihat jadwal mengajar.<br>• Melakukan absensi dengan scan QR/Barcode menggunakan kamera HP.<br>• Melakukan absensi manual apabila scan tidak dapat dilakukan.<br>• Menginput dan mengelola nilai santri.<br>• Membuat dan mengelola subbab pelajaran.<br>• Mencetak data absensi.<br>• Logout. |
| Santri | Santri merupakan pihak yang mengikuti kegiatan pembelajaran, tetapi tidak menggunakan sistem secara langsung. | • Tidak memiliki akun.<br>• Tidak melakukan login.<br>• Tidak memiliki halaman sistem.<br>• Menerima QR/Barcode yang telah dicetak oleh Admin.<br>• Membawa QR/Barcode saat mengikuti pembelajaran untuk digunakan dalam proses absensi. |

#### Hubungan Antar Pengguna

Hubungan antar pengguna dalam sistem dapat dijelaskan sebagai berikut:

1. Admin mengelola data utama sistem, meliputi data santri, guru, admin, kelas, kapasitas kelas, jadwal, dan pembagian guru.
2. Admin membuat dan mencetak QR/Barcode untuk setiap santri yang akan digunakan sebagai identitas dalam proses absensi.
3. Guru melihat jadwal mengajar yang telah dibuat oleh Admin.
4. Guru melakukan pencatatan kehadiran santri dengan memindai QR/Barcode menggunakan kamera HP.
5. Apabila QR/Barcode tidak dapat dipindai, Guru dapat melakukan absensi secara manual.
6. Guru mengelola nilai dan subbab pelajaran sesuai kegiatan pembelajaran.
7. Admin dapat melihat serta mencetak data laporan nilai dan absensi.
8. Santri tidak berinteraksi langsung dengan sistem. Santri hanya membawa QR/Barcode yang digunakan Guru dalam proses absensi.

#### Ringkasan Hak Akses

| Fitur | Admin | Guru | Santri |
|---|---|---|---|
| Login | ✓ | ✓ | – |
| Kelola Santri | ✓ | – | – |
| Kelola Guru | ✓ | – | – |
| Kelola Admin | ✓ | – | – |
| QR/Barcode Santri | ✓ | Scan | – |
| Kelola Kelas | ✓ | – | – |
| Atur Kapasitas | ✓ | – | – |
| Kelola Jadwal | ✓ | – | – |
| Tentukan Guru | ✓ | – | – |
| Lihat Jadwal | ✓ | ✓ | – |
| Absensi QR/Barcode | – | ✓ | – |
| Absensi Manual | – | ✓ | – |
| Kelola Nilai | – | ✓ | – |
| Kelola Subbab | – | ✓ | – |
| Cetak Nilai | ✓ | – | – |
| Cetak Absensi | ✓ | ✓ | – |
| Logout | ✓ | ✓ | – |

Keterangan:

- ✓ = memiliki akses,
- – = tidak memiliki akses.

## 2.6 Proses Bisnis

### 2.6.1 Identifikasi Proses Bisnis SIMAK TQA Darussalam

Berdasarkan hasil analisis kebutuhan, terdapat beberapa proses bisnis utama yang menjadi ruang lingkup dalam pengembangan Sistem Informasi Manajemen Akademik TQA Darussalam (SIMAK TQA Darussalam). Proses bisnis tersebut berkaitan dengan pengelolaan data santri, guru, kelas berdasarkan kemampuan, jadwal pembelajaran, kehadiran, nilai, subbab pembelajaran, serta pelaporan akademik.

Adapun proses bisnis utama yang diidentifikasi adalah sebagai berikut:

1. **Manajemen Data Santri**

   Proses bisnis untuk mengelola data santri yang mengikuti kegiatan pembelajaran di TQA Darussalam. Data santri dikelola oleh Admin dan menjadi dasar dalam proses pembagian kelas, pencatatan kehadiran, serta pengelolaan nilai. Setiap santri juga memiliki QR Code/barcode yang digunakan sebagai identitas dalam proses absensi.

2. **Manajemen Data Guru**

   Proses bisnis untuk mengelola data guru yang mengajar di TQA Darussalam. Data guru digunakan dalam pengaturan kegiatan pembelajaran dan penentuan guru yang mengajar pada jadwal tertentu.

3. **Manajemen Kelas dan Tingkat Kemampuan**

   Proses bisnis untuk mengelola pembagian santri berdasarkan kemampuan dalam pembelajaran Al-Qur'an. Pembagian tidak menggunakan tingkatan kelas formal seperti kelas 1, 2, atau 3, tetapi berdasarkan tingkat kemampuan, yaitu Mubtadi', Mutawassit, dan Mutqin. Admin mengatur kelas serta kapasitas santri sesuai dengan kebutuhan pembelajaran.

4. **Manajemen Jadwal Pembelajaran**

   Proses bisnis untuk mengatur jadwal kegiatan pembelajaran TQA Darussalam. Jadwal disesuaikan dengan jenis pembelajaran yang dilaksanakan, seperti tahsin, tahfidz, dan tafsir. Admin membuat jadwal dan menentukan guru yang bertugas mengajar pada kegiatan tersebut, sedangkan Guru dapat melihat jadwal yang telah ditentukan.

5. **Manajemen Kehadiran Santri**

   Proses bisnis untuk mencatat kehadiran santri pada setiap kegiatan pembelajaran. Guru melakukan absensi menggunakan scan QR Code/barcode melalui kamera perangkat. Apabila QR Code/barcode tidak dapat dipindai, Guru dapat melakukan pencatatan kehadiran secara manual.

6. **Manajemen Nilai Santri**

   Proses bisnis untuk mengelola nilai santri yang dilakukan oleh Guru. Nilai digunakan untuk mencatat hasil pembelajaran santri dan dapat dikelola sesuai dengan kebutuhan penilaian TQA. Hasil penilaian dapat digunakan sebagai bagian dari laporan hasil belajar pada akhir semester.

7. **Manajemen Subbab Pembelajaran**

   Proses bisnis untuk mengelola subbab atau materi pembelajaran yang digunakan dalam kegiatan TQA. Guru dapat membuat dan mengelola subbab sesuai dengan kegiatan pembelajaran yang dilaksanakan.

8. **Pelaporan dan Pencetakan**

   Proses bisnis untuk menyediakan data akademik dalam bentuk laporan. Admin dapat melihat dan mencetak laporan kehadiran dan nilai santri, sedangkan Guru dapat mencetak data absensi yang diperlukan dalam kegiatan pembelajaran.

9. **Manajemen Pengguna dan Hak Akses**

   Proses bisnis untuk mengatur pengguna yang dapat mengakses sistem. Sistem membedakan hak akses Admin dan Guru sesuai dengan tugas masing-masing. Admin memiliki akses terhadap pengelolaan data utama sistem, sedangkan Guru memiliki akses terhadap kegiatan pembelajaran, absensi, nilai, dan subbab pembelajaran.

### 2.6.2 Proses Bisnis Sebelum Sistem (As-Is / Manual)

Sebelum diterapkannya SIMAK TQA Darussalam, proses pengelolaan akademik, terutama pencatatan kehadiran santri, Pembuatan jadwal pembelajaran dilakukan secara manual oleh Admin, dengan menyesuaikan kegiatan pembelajaran dan guru yang mengajar. Jadwal pembelajaran dapat berbeda sesuai kegiatan yang dilaksanakan, seperti tahsin, tahfidz, dan tafsir. masih dilakukan secara manual. Proses tersebut melibatkan Admin dan Guru, sedangkan santri mengikuti kegiatan pembelajaran dan kehadirannya dicatat oleh Guru.

Proses diawali oleh Admin yang menyiapkan dan mencetak lembar absensi setiap minggu. Lembar absensi tersebut kemudian digunakan oleh Guru untuk mencatat kehadiran santri pada kegiatan pembelajaran yang berlangsung. Guru mengisi absensi secara manual berdasarkan santri yang hadir pada kegiatan tersebut.

Kegiatan pembelajaran TQA Darussalam tidak menggunakan jadwal pembelajaran yang sama untuk setiap pertemuan. Kegiatan dapat disesuaikan dengan jenis pembelajaran, seperti tahsin, tahfidz, dan tafsir. Oleh karena itu, Guru yang mengisi lembar absensi juga dapat berbeda sesuai dengan kegiatan pembelajaran yang dilaksanakan.

Selain itu, pembagian santri tidak berdasarkan kelas formal seperti kelas 1, 2, atau 3, tetapi berdasarkan kemampuan santri, yaitu Mubtadi', Mutawassit, dan Mutqin. Pengelolaan pembagian tersebut masih dilakukan secara administratif dan belum terintegrasi dalam sistem.

Setelah kegiatan pembelajaran selesai, data kehadiran masih tersimpan dalam lembar absensi manual. Hal tersebut menyebabkan data kehadiran belum terpusat dalam satu sistem dan proses pencarian maupun rekapitulasi data membutuhkan pengelolaan secara manual.

Untuk proses penilaian, TQA Darussalam saat ini belum menggunakan pencatatan nilai secara rutin seperti sistem penilaian sekolah formal. Penilaian direncanakan dilakukan pada akhir semester. Santri yang telah menyelesaikan pendidikan dapat memperoleh sertifikat atau ijazah, sedangkan santri yang masih mengikuti pendidikan dapat memperoleh laporan hasil belajar.

Berdasarkan proses tersebut, alur As-Is TQA Darussalam dapat digambarkan melalui diagram swimlane yang menunjukkan pembagian aktivitas antara Admin, Guru, dan Santri.

[TIDAK TERBACA]

#### Penjelasan Alur BPMN

| No. | Lane | Aktivitas | Penjelasan Proses | Hasil/Output |
|---|---|---|---|---|
| 1 | Admin | Menentukan Kegiatan Pembelajaran | Admin menentukan kegiatan pembelajaran yang akan dilaksanakan sesuai program pembelajaran TQA. | Kegiatan pembelajaran ditentukan |
| 2 | Admin | Menyusun Jadwal Pembelajaran Secara Manual | Admin menyusun jadwal pembelajaran secara manual, termasuk mengatur kegiatan pembelajaran, pembagian santri, dan guru yang mengajar. | Jadwal pembelajaran tersedia |
| 3 | Admin | Menentukan Guru Pengajar | Admin menentukan guru yang akan melaksanakan kegiatan pembelajaran sesuai jadwal yang telah disusun. | Guru pengajar ditentukan |
| 4 | Admin | Menyiapkan Lembar Absensi Mingguan | Admin menyiapkan lembar absensi yang akan digunakan untuk mencatat kehadiran santri dalam kegiatan pembelajaran. | Lembar absensi tersedia |
| 5 | Admin | Mencetak Lembar Absensi | Admin mencetak lembar absensi secara manual untuk digunakan dalam kegiatan pembelajaran setiap minggu. | Lembar absensi tercetak |
| 6 | Guru | Menerima Lembar Absensi | Guru menerima lembar absensi yang telah disiapkan dan dicetak oleh Admin untuk digunakan selama pembelajaran. | Lembar absensi diterima Guru |
| 7 | Guru | Melaksanakan Pembelajaran | Guru melaksanakan kegiatan pembelajaran sesuai jadwal yang telah ditentukan. Kegiatan dapat berbeda berdasarkan hari, misalnya tahsin, tahfidz, atau tafsir. | Pembelajaran dilaksanakan |
| 8 | Santri | Hadir dalam Pembelajaran | Santri hadir dan mengikuti kegiatan pembelajaran sesuai jadwal dan kelompok kemampuan yang ditentukan. | Santri mengikuti pembelajaran |
| 9 | Santri | Mengikuti Kegiatan Pembelajaran | Santri mengikuti kegiatan pembelajaran yang diberikan oleh Guru sesuai materi dan kegiatan pada hari tersebut. | Kegiatan pembelajaran diikuti |
| 10 | Guru | Mencatat Kehadiran Santri Secara Manual | Guru mencatat kehadiran santri pada lembar absensi yang telah disediakan oleh Admin. | Kehadiran santri tercatat |
| 11 | Guru | Menyimpan Catatan Absensi | Lembar absensi yang telah diisi menjadi catatan kehadiran santri untuk kegiatan pembelajaran. | Catatan kehadiran tersedia |
| 12 | Guru | Melakukan Penilaian Santri | Guru melakukan penilaian terhadap santri berdasarkan proses dan hasil pembelajaran yang telah dilaksanakan. | Hasil penilaian diperoleh |
| 13 | Guru | Mencatat Nilai Secara Manual | Guru mencatat hasil penilaian santri secara manual. Pengelolaan nilai belum dilakukan dalam sistem akademik yang terstruktur. | Catatan nilai tersedia |
| 14 | Guru | Melakukan Penilaian Akhir Semester | Penilaian santri dilakukan pada akhir semester sebagai bagian dari evaluasi hasil pembelajaran. | Hasil penilaian akhir semester |
| 15 | Admin/Guru | Menyiapkan Hasil Akademik | Hasil kehadiran dan penilaian yang telah dilakukan digunakan sebagai catatan akademik santri. | Data akademik santri tersedia secara manual |
| 16 | Admin/Guru | Penyelesaian Proses Akademik | Proses akademik manual selesai setelah pencatatan kehadiran dan penilaian santri dilakukan. | Proses akademik selesai |

### 2.6.3 Proses Bisnis Setelah Sistem (To-Be / Terkomputerisasi)

Pada proses bisnis setelah sistem (To-Be), pengelolaan akademik TQA Darussalam dilakukan menggunakan SIMAK TQA Darussalam secara terkomputerisasi. Proses yang sebelumnya dilakukan secara manual, seperti pengelolaan data, jadwal, dan pencatatan kehadiran, dialihkan ke dalam sistem.

Dalam BPMN/Swimlane, proses melibatkan Admin, Guru, Santri, dan Sistem. Admin bertugas mengelola data akademik, kelas, kapasitas, jadwal, pembagian guru, serta membuat dan mencetak QR Code santri. Guru menggunakan sistem untuk melihat jadwal, melakukan absensi dengan memindai QR Code, melakukan absensi manual apabila QR Code mengalami kendala, mengelola subbab pembelajaran, dan memasukkan nilai santri. Santri tetap dilibatkan sebagai peserta proses karena mengikuti pembelajaran dan membawa serta menunjukkan QR Code untuk keperluan absensi, tetapi santri tidak login atau menggunakan sistem secara langsung. Sementara itu, Sistem berperan dalam memvalidasi QR Code serta menyimpan data kehadiran dan nilai.

Dengan demikian, alur To-Be menggambarkan perpindahan dari proses manual menuju proses yang lebih terstruktur dan terkomputerisasi, terutama pada pengelolaan jadwal, absensi, nilai, dan data akademik.

[TIDAK TERBACA]

#### Penjelasan Alur BPMN

| No. | Lane | Aktivitas | Penjelasan Proses | Hasil/Output |
|---|---|---|---|---|
| 1 | Sistem | Start | Proses bisnis dimulai ketika pengguna akan mengakses SIMAK TQA Darussalam. | Proses dimulai |
| 2 | Sistem | Login ke Sistem | Pengguna memasukkan username dan password untuk mengakses sistem. | Data login diterima sistem |
| 3 | Sistem | Login Berhasil? | Sistem melakukan validasi terhadap data login yang dimasukkan pengguna. | Login berhasil atau gagal |
| 4 | Sistem | Login Kembali | Jika login tidak berhasil, pengguna diarahkan kembali ke halaman login untuk memasukkan data login yang benar. | Pengguna dapat Mencoba login kembali |
| 5 | Sistem | Role Pengguna | Jika login berhasil, sistem menentukan hak akses berdasarkan role pengguna, yaitu Admin atau Guru. | Role Admin/Guru ditentukan |
| 6 | Admin | Dashb0rd dmin | Admin masuk ke halaman dashboard setelah berhasil login sebagai Admin. | Dashboard Admin tampil |
| 7 | Admin | Kelola Data User | Admin mengelola data pengguna yang diperlukan dalam sistem, seperti data santri, guru, dan pengguna lainnya. | Data user terkelola |
| 8 | Admin | Kelola Jadwal | Admin menyusun dan mengatur jadwal pembelajaran TQA sesuai kegiatan dan guru yang ditentukan. | Jadwal pembelajaran dibuat |
| 9 | Sistem | Simpan Jadwal | Sistem menyimpan jadwal yang telah dibuat oleh Admin ke dalam database. | Data jadwal tersimpan |
| 10 | Admin | Cetak Barcode Santri | Admin membuat dan mencetak barcode/QR Code yang digunakan sebagai identitas santri untuk proses absensi. | Barcode/QR santri tercetak |
| 11 | Sistem | Simpan Data QR Code | Sistem menyimpan data barcode/QR Code yang berkaitan dengan data santri. | Data QR Code tersimpan |
| 12 | Guru | Dashboard Guru | Guru masuk ke dashboard setelah berhasil login sebagai Guru. | Dashboard Guru tampil |
| 13 | Guru | Melihat Jadwal | Guru melihat jadwal pembelajaran yang telah dibuat oleh Admin. | Jadwal pembelajaran diketahui Guru |
| 14 | Guru | Melakukan Pembelajaran | Guru melaksanakan kegiatan pembelajaran sesuai jadwal yang telah ditentukan. | Pembelajaran dilaksanakan |
| 15 | Santri | Hadir dalam Pembelajaran | Santri hadir dan mengikuti kegiatan pembelajaran sesuai jadwal. | Santri mengikuti pembelajaran |
| 16 | Santri | Menunjukkan Barcode Absensi | Santri menunjukkan barcode/QR Code yang telah diberikan untuk digunakan dalam proses absensi. | QR Code siap dipindai |
| 17 | Guru | Scan Barcode | Guru melakukan pemindaian barcode/QR Code santri menggunakan kamera perangkat. | Data QR dikirim untuk divalidasi |
| 18 | Sistem | Validasi Barcode | Sistem memeriksa apakah barcode/QR Code yang dipindai sesuai dengan data santri yang tersimpan. | Barcode valid/tidak valid |
| 19 | Sistem | Barcode Berhasil? | Sistem menentukan hasil proses pemindaian barcode. | Berhasil atau tidak berhasil |
| 20 | Sistem | Simpan Absensi | Jika barcode berhasil divalidasi, sistem mencatat dan menyimpan kehadiran santri. | Data kehadiran tersimpan |
| 21 | Guru | Absensi Manual di Sistem | Jika pemindaian barcode tidak berhasil, Guru melakukan pencatatan kehadiran santri secara manual melalui sistem. | Data absensi manual |
| 22 | Sistem | Simpan Absensi | Sistem menyimpan hasil absensi manual yang telah dilakukan oleh Guru. | Data kehadiran tersimpan |
| 23 | Guru | Input Nilai | Guru memasukkan hasil penilaian santri ke dalam sistem sesuai kegiatan pembelajaran atau penilaian yang dilakukan. | Data nilai dimasukkan |
| 24 | Sistem | Simpan Nilai | Sistem menyimpan data nilai santri yang telah dimasukkan oleh Guru. | Data nilai tersimpan |
| 25 | Guru | Kelola Laporan | Guru melihat dan mengelola laporan akademik yang berkaitan dengan data pembelajaran, kehadiran, dan nilai. | Laporan dapat dilihat |
| 26 | Admin | Kelola Laporan | Admin melihat dan mengelola laporan akademik yang diperlukan untuk administrasi TQA. | Laporan dapat dilihat |
| 27 | Sistem | Cetak Laporan Nilai/Absensi | Sistem menyediakan laporan nilai dan absensi yang dapat dicetak oleh pengguna yang memiliki hak akses. | Laporan nilai/absensi tercetak |
| 28 | Sistem | End | Proses bisnis selesai setelah laporan berhasil dikelola atau dicetak. | Proses selesai |

## 2.7 Perancangan Sistem (UML)

### 2.7.1 Flowchart

Flowchart SIMAK TQA Darussalam menggambarkan alur penggunaan sistem informasi manajemen akademik berdasarkan hak akses pengguna. Sistem memiliki dua pengguna utama, yaitu Admin dan Guru. Masing-masing pengguna memiliki fungsi dan tanggung jawab yang berbeda dalam pengelolaan data akademik TQA Darussalam. Alur sistem dimulai dari proses login, kemudian pengguna diarahkan sesuai dengan role masing-masing hingga proses pengelolaan akademik dan pelaporan selesai.

[TIDAK TERBACA]

#### a. Login

Pengguna sistem melakukan login terlebih dahulu untuk dapat mengakses SIMAK TQA Darussalam. Setelah memasukkan data login, sistem melakukan pemeriksaan terhadap keberhasilan login. Apabila login tidak berhasil, pengguna diarahkan kembali ke halaman login. Apabila login berhasil, pengguna diarahkan berdasarkan role pengguna, yaitu Admin atau Guru.

#### b. Admin

Admin merupakan pengguna yang bertanggung jawab terhadap pengelolaan data dan administrasi utama dalam sistem. Proses yang dilakukan Admin meliputi:

- Dashboard Admin: Admin masuk ke halaman utama untuk mengakses fungsi pengelolaan sistem.
- Kelola User: Admin mengelola data pengguna, termasuk data santri, guru, dan admin.
- Kelola Akademik: Admin mengelola data yang berkaitan dengan kebutuhan akademik TQA Darussalam.
- Kelola Jadwal: Admin mengatur jadwal pembelajaran dan menentukan guru yang mengajar.
- Cetak QR/Barcode Santri: Admin membuat dan mencetak QR/Barcode yang digunakan santri sebagai identitas untuk proses absensi.

Setelah QR/Barcode dicetak, QR/Barcode tersebut digunakan oleh santri pada saat mengikuti kegiatan pembelajaran.

#### c. Guru

Guru merupakan pengguna yang berperan dalam pelaksanaan kegiatan pembelajaran dan pengelolaan data akademik santri. Proses yang dilakukan Guru meliputi:

- Dashboard Guru: Guru mengakses halaman utama sesuai dengan hak aksesnya.
- Lihat Jadwal: Guru melihat jadwal pembelajaran yang telah diatur oleh Admin.
- Melakukan Pembelajaran: Guru melaksanakan kegiatan pembelajaran sesuai jadwal dan kegiatan TQA.
- Kelola Absensi: Guru melakukan pencatatan kehadiran santri melalui pemindaian QR/Barcode atau menggunakan absensi manual.
- Kelola Nilai: Guru memasukkan dan mengelola nilai santri berdasarkan hasil pembelajaran.
- Kelola Subbab Pembelajaran: Guru mengelola subbab atau materi pembelajaran yang digunakan dalam kegiatan belajar.

#### d. Proses Absensi Santri

Proses absensi dimulai ketika santri hadir dan mengikuti kegiatan pembelajaran. Santri menunjukkan QR/Barcode yang telah diberikan oleh Admin kepada Guru. Selanjutnya, Guru melakukan pemindaian QR/Barcode tersebut melalui sistem.

Sistem kemudian melakukan pemeriksaan terhadap QR/Barcode. Apabila QR/Barcode valid, data kehadiran santri disimpan ke dalam sistem. Apabila QR/Barcode tidak dapat digunakan atau tidak valid, Guru dapat melakukan absensi secara manual. Setelah itu, data absensi disimpan sebagai data kehadiran santri.

#### e. Pengelolaan Laporan

Setelah proses pengelolaan absensi dan nilai dilakukan, data akademik dapat digunakan dalam pengelolaan laporan. Laporan tersebut mencakup data yang berkaitan dengan absensi dan nilai santri. Data yang telah dikelola kemudian dapat digunakan sebagai informasi akademik TQA Darussalam.

#### f. Logout

Setelah selesai menggunakan sistem, Admin dan Guru dapat melakukan logout untuk mengakhiri sesi penggunaan sistem. Setelah proses logout selesai, alur sistem berakhir pada END.

### 2.7.2 Use Case Diagram

Use case diagram ini menggambarkan interaksi antara aktor dan fungsi utama sistem dalam SIMAK TQA Darussalam (Sistem Informasi Manajemen Akademik TQA Darussalam). Sistem ini terdiri atas dua aktor utama, yaitu Admin dan Guru, yang memiliki hak akses serta peran berbeda dalam menjalankan proses pengelolaan akademik TQA Darussalam.

Admin memiliki peran dalam pengelolaan data utama, pengguna, jadwal, barcode/QR santri, serta laporan akademik. Sementara itu, Guru memiliki peran dalam pelaksanaan kegiatan pembelajaran, pengelolaan absensi, pengelolaan nilai, pengelolaan subbab pembelajaran, dan melihat jadwal.

Santri tidak termasuk sebagai aktor langsung dalam use case diagram karena santri tidak memiliki akun, tidak melakukan login, dan tidak mengakses sistem secara langsung. Santri hanya menggunakan barcode/QR Code yang diberikan untuk mendukung proses absensi.

[TIDAK TERBACA]

#### a. Aktor dan peran utama

1) **Admin**

Admin memiliki peran sebagai pengelola utama dalam SIMAK TQA Darussalam dan bertanggung jawab terhadap pengelolaan data akademik serta administrasi sistem. Adapun use case yang dijalankan oleh Admin meliputi:

- Login: Admin melakukan login untuk masuk ke dalam sistem menggunakan akun yang telah tersedia.
- Kelola User: Admin mengelola data pengguna yang terdapat dalam sistem, termasuk data santri, guru, dan admin sesuai kebutuhan pengelolaan sistem.
- Cetak Barcode Santri: Admin membuat dan mencetak barcode/QR Code santri yang digunakan sebagai identitas untuk proses absensi.
- Kelola Akademik: Admin mengelola data dan kebutuhan akademik yang diperlukan dalam pelaksanaan kegiatan TQA.
- Kelola Jadwal: Admin dapat membuat, menambah, mengedit, dan menghapus jadwal pembelajaran pada sistem dengan menentukan kelas, mata pelajaran, hari, waktu pembelajaran, serta guru yang bertugas mengajar. Jadwal yang telah disimpan akan ditampilkan pada sistem sehingga Guru dapat melihat jadwal mengajarnya sesuai kelas dan waktu yang telah ditentukan.Kelola Laporan Absen & Nilai: Admin mengelola dan melihat informasi laporan yang berkaitan dengan kehadiran dan nilai santri.
- Cetak Absen & Nilai: Admin dapat mencetak laporan absensi dan nilai santri.
- Logout: Admin keluar dari sistem setelah selesai melakukan aktivitas.

2) **Guru**

Guru memiliki peran dalam pelaksanaan kegiatan pembelajaran dan pengelolaan data akademik yang berkaitan langsung dengan santri. Adapun use case yang dijalankan oleh Guru meliputi:

- Login: Guru melakukan login untuk masuk ke dalam sistem sesuai dengan akun dan hak aksesnya.
- Kelola Absensi: Guru mengelola kehadiran santri melalui pemindaian barcode/QR Code. Apabila proses pemindaian tidak berhasil, Guru dapat melakukan absensi secara manual melalui sistem.
- Cetak Absensi: Guru dapat mencetak data atau laporan kehadiran santri sesuai kebutuhan.
- Kelola Nilai: Guru memasukkan dan mengelola nilai santri berdasarkan hasil penilaian pembelajaran.
- Kelola Subbab Pembelajaran: Guru membuat dan mengelola subbab pembelajaran yang digunakan dalam kegiatan pembelajaran.
- Lihat Jadwal: Guru melihat jadwal pembelajaran yang telah ditentukan oleh Admin.
- Logout: Guru keluar dari sistem setelah selesai melakukan aktivitas.

#### b. Alur semua sistem

1. Admin dan Guru memulai dengan Login ke dalam sistem menggunakan akun masing-masing.
2. Sistem melakukan validasi login untuk memastikan data pengguna benar. Jika login tidak berhasil, pengguna diarahkan kembali ke halaman login.
3. Jika login berhasil, sistem menentukan role pengguna, yaitu Admin atau Guru, kemudian memberikan akses sesuai dengan hak akses masing-masing.
4. Admin mengelola data user yang diperlukan dalam sistem, termasuk data santri dan guru.
5. Admin mengelola data akademik dan jadwal pembelajaran, termasuk pengaturan jadwal yang akan digunakan oleh Guru.
6. Admin membuat dan mencetak barcode/QR Code santri sebagai identitas yang digunakan dalam proses absensi. Data barcode/QR Code tersebut disimpan dalam sistem.
7. Guru melihat jadwal pembelajaran yang telah ditentukan oleh Admin dan melaksanakan kegiatan pembelajaran sesuai jadwal.
8. Santri hadir dan mengikuti pembelajaran kemudian menunjukkan barcode/QR Code kepada Guru untuk proses absensi.
9. Guru melakukan scan barcode/QR Code santri menggunakan perangkat yang digunakan untuk mengakses sistem.
10. Sistem melakukan validasi barcode/QR Code. Jika barcode berhasil dikenali dan sesuai dengan data santri, sistem menyimpan data kehadiran.
11. Jika proses scan barcode/QR Code tidak berhasil, Guru dapat melakukan absensi secara manual melalui sistem, kemudian data kehadiran disimpan oleh sistem.
12. Setelah proses pembelajaran, Guru mengelola subbab pembelajaran dan memasukkan nilai santri berdasarkan hasil pembelajaran dan penilaian yang dilakukan.
13. Sistem menyimpan data nilai santri sehingga data dapat digunakan dalam pengelolaan laporan akademik.
14. Admin dan Guru dapat mengakses laporan sesuai dengan hak akses masing-masing.
15. Admin dapat mencetak laporan absensi dan nilai, sedangkan Guru dapat mengakses dan mencetak data absensi sesuai kebutuhan.
16. Setelah seluruh aktivitas selesai dilakukan, Admin atau Guru dapat melakukan Logout untuk mengakhiri sesi penggunaan sistem.

Use case diagram ini menunjukkan bahwa SIMAK TQA Darussalam merupakan sistem akademik berbasis role-based access, di mana setiap pengguna memiliki fungsi dan hak akses yang berbeda. Admin berfokus pada pengelolaan data utama, akademik, jadwal, barcode/QR Code, dan laporan, sedangkan Guru berfokus pada kegiatan pembelajaran, absensi, nilai, subbab pembelajaran, dan jadwal.

#### c. Evaluasi Sistem

1) **Admin**

- Admin memiliki akses terhadap fungsi utama pengelolaan sistem sesuai dengan hak aksesnya.
- Admin bertugas mengelola data user yang diperlukan dalam sistem Meliputi (Santri, Guru dan Admin).
- Admin bertugas mengelola data akademik seperti kelas, mata Pelajaran, kapasitas per kelas dan jadwal pembelajaran.
- Admin dapat membuat dan mencetak barcode/QR Code santri untuk digunakan dalam proses absensi.
- Admin dapat melihat dan mengelola laporan absensi dan nilai.
- Admin dapat mencetak laporan akademik sesuai kebutuhan.
- Admin dapat melakukan logout setelah selesai menggunakan sistem.

2) **Guru**

- Guru dapat melakukan login menggunakan akun yang telah disediakan.
- Setelah login, Guru dapat mengakses dashboard sesuai hak aksesnya.
- Guru dapat melihat jadwal pembelajaran yang telah dibuat oleh Admin.
- Guru dapat melakukan proses absensi santri menggunakan scan barcode/QR Code.
- Jika proses scan tidak berhasil, Guru dapat melakukan absensi secara manual melalui sistem.
- Guru dapat mengelola nilai santri berdasarkan hasil pembelajaran.
- Guru dapat mengelola subbab pembelajaran.
- Guru dapat melihat dan mencetak data absensi sesuai kebutuhan.
- Guru dapat melakukan logout setelah selesai menggunakan sistem.

3) **Proses Absensi Santri**

- Santri tidak melakukan login ke dalam sistem.
- Santri mendapatkan barcode/QR Code yang telah dibuat dan dicetak oleh Admin.
- Santri membawa barcode/QR Code ketika mengikuti kegiatan pembelajaran.
- Guru melakukan scan barcode/QR Code santri.
- Sistem melakukan validasi terhadap barcode/QR Code.
- Jika barcode valid, sistem menyimpan data kehadiran santri.
- Jika barcode tidak berhasil dipindai, Guru dapat melakukan absensi secara manual.
- Data kehadiran yang telah dicatat dapat digunakan untuk laporan absensi.

4) **Proses Pengelolaan Nilai**

- Guru melakukan penilaian terhadap santri berdasarkan hasil pembelajaran.
- Guru memasukkan nilai santri ke dalam sistem.
- Sistem menyimpan data nilai yang telah dimasukkan.
- Data nilai dapat digunakan dalam laporan akademik.
- Admin dapat melihat dan mencetak laporan nilai sesuai hak aksesnya.

5) **Proses Pengelolaan Jadwal**

- Admin bertanggung jawab dalam mengelola jadwal pembelajaran.
- Admin menentukan jadwal dan guru pengajar sesuai kebutuhan kegiatan TQA.
- Sistem menyimpan jadwal yang telah dibuat.
- Guru dapat melihat jadwal yang telah ditentukan oleh Admin.
- Guru menggunakan jadwal tersebut sebagai acuan dalam melaksanakan pembelajaran.

6) **Proses Pengelolaan Laporan**

- Admin dapat mengelola laporan akademik yang berkaitan dengan absensi dan nilai.
- Guru dapat melihat dan mengakses laporan sesuai hak aksesnya.
- Sistem menyediakan data laporan berdasarkan data yang telah tersimpan.
- Laporan dapat digunakan untuk kebutuhan administrasi dan evaluasi akademik.
- Admin dan Guru dapat mencetak laporan sesuai dengan hak akses yang diberikan.

### 2.7.3 Activity Diagram

#### 2.7.3.1 Activity Diagram Login

[TIDAK TERBACA]

Activity Diagram Login menggambarkan proses pengguna masuk ke dalam Sistem Informasi TQA Darussalam. Proses dimulai ketika pengguna membuka halaman login, kemudian memasukkan email dan password. Selanjutnya, sistem menerima data login dan melakukan validasi dengan memeriksa kesesuaian data akun pada database.

Apabila email dan password yang dimasukkan valid, sistem akan mengarahkan pengguna ke halaman utama sesuai dengan hak akses masing-masing. Namun, jika data yang dimasukkan tidak sesuai, sistem akan menampilkan pesan kesalahan dan meminta pengguna memasukkan kembali email dan password. Proses ini bertujuan untuk memastikan bahwa hanya pengguna yang memiliki akun valid yang dapat mengakses sistem sesuai dengan perannya.

#### 2.7.3.2 Activity Diagram Logout

[TIDAK TERBACA]

Activity Diagram Logout menggambarkan proses pengguna keluar dari Sistem Informasi TQA Darussalam. Proses dimulai ketika pengguna menekan tombol logout. Sistem kemudian menerima permintaan tersebut dan menghapus atau mengakhiri sesi pengguna melalui mekanisme autentikasi yang digunakan.

Setelah proses logout berhasil, sistem menampilkan pesan bahwa pengguna telah berhasil keluar dan mengarahkan pengguna kembali ke halaman login. Proses ini bertujuan untuk mengakhiri akses pengguna setelah selesai menggunakan sistem serta membantu menjaga keamanan akun dan data yang dikelola di dalamnya.

#### 2.7.3.3 Activity Diagram Cetak Barcode Santri

[TIDAK TERBACA]

Activity Diagram Cetak Barcode Santri menjelaskan proses Admin dalam mencetak barcode berdasarkan data santri yang tersedia di dalam sistem. Proses dimulai ketika Admin membuka menu Kelola User. Sistem kemudian menampilkan data santri yang terdaftar, lalu Admin memilih santri yang barcode-nya akan dicetak

Setelah santri dipilih, Admin menekan fitur Print untuk menjalankan proses pencetakan. Sistem kemudian memproses permintaan tersebut hingga barcode berhasil dicetak. Fitur ini bertujuan untuk mempermudah identifikasi santri dan mendukung proses administrasi, khususnya pencatatan absensi menggunakan pemindaian barcode apabila fitur tersebut telah terintegrasi dengan sistem.

#### 2.7.3.4 Activity Diagram Kelola Laporan Absensi dan Nilai

[TIDAK TERBACA]

Activity Diagram Kelola Laporan Absensi dan Nilai menggambarkan proses Admin dalam melihat laporan terkait kehadiran dan nilai santri. Proses dimulai ketika Admin membuka menu Kelola Laporan. Sistem kemudian menampilkan menu laporan yang tersedia, lalu Admin memilih jenis laporan absensi atau nilai yang ingin dilihat.

Setelah pilihan laporan ditentukan, sistem mengambil data yang dibutuhkan dan mengirimkan permintaan ke database untuk mencari data yang sesuai. Database kemudian mengirimkan data tersebut kepada sistem untuk diproses dan ditampilkan dalam bentuk laporan. Admin selanjutnya dapat melihat laporan yang dihasilkan sebagai bahan pemantauan kegiatan akademik TQA Darussalam.

#### 2.7.3.5 Activity Diagram Kelola Akademik

[TIDAK TERBACA]

Activity Diagram Kelola Akademik menggambarkan proses Admin dalam mengelola data akademik pada Sistem Informasi TQA Darussalam. Proses dimulai ketika Admin membuka menu Kelola Akademik, kemudian sistem menampilkan data akademik yang tersedia. Admin selanjutnya memilih jenis pengelolaan yang akan dilakukan, yaitu pengelolaan mata pelajaran atau kelas.

Pada pengelolaan mata pelajaran, Admin dapat menambah, mengubah, atau menghapus data mata pelajaran. Sementara itu, pada pengelolaan kelas, Admin dapat membuat kelas baru dan menentukan kapasitas kelas. Setelah perubahan selesai, Admin menekan tombol Simpan. Sistem kemudian mengirimkan perubahan tersebut ke database untuk disimpan. Setelah proses penyimpanan berhasil, sistem menampilkan kembali data akademik yang telah diperbarui agar Admin dapat memeriksa hasil perubahan.

#### 2.7.3.6 Activity Diagram Kelola Absensi oleh Guru

[TIDAK TERBACA]

Activity Diagram Kelola Absensi menggambarkan proses Guru dalam mencatat kehadiran santri. Proses dimulai ketika Guru membuka menu Absensi. Sistem kemudian menampilkan halaman absensi, lalu Guru memilih kelas dan jadwal pembelajaran yang sesuai.

Setelah itu, Guru memilih metode pencatatan absensi, yaitu melalui pemindaian barcode atau secara manual. Jika menggunakan barcode, Guru memindai barcode santri untuk mengidentifikasi santri yang bersangkutan. Jika menggunakan metode manual, Guru memilih santri dari daftar yang tersedia dan menentukan status kehadirannya. Data dari kedua metode tersebut kemudian diteruskan ke sistem untuk disimpan ke database. Setelah proses penyimpanan selesai, sistem menampilkan hasil absensi kepada Guru agar dapat diperiksa kembali.

#### 2.7.3.7 Activity Diagram Kelola Schedule

[TIDAK TERBACA]

Activity Diagram Kelola Schedule menggambarkan proses Guru dalam mengelola subbab materi pembelajaran berdasarkan kelas dan jadwal yang tersedia. Proses dimulai ketika Guru membuka menu Subbab Pelajaran. Sistem kemudian menampilkan daftar subbab pembelajaran, lalu Guru memilih kelas dan jadwal yang akan dikelola.

Setelah memilih kelas dan jadwal, Guru memasukkan atau memperbarui informasi subbab materi pembelajaran. Sistem menerima perubahan tersebut dan menyimpannya ke database. Setelah proses penyimpanan selesai, sistem menampilkan kembali data subbab pembelajaran yang telah diperbarui. Dengan adanya fitur ini, Guru dapat mengelola materi pembelajaran secara lebih terstruktur sesuai dengan kebutuhan kegiatan belajar mengajar di TQA Darussalam.

#### 2.7.3.8 Activity Diagram Kelola Nilai

[TIDAK TERBACA]

Activity Diagram Kelola Nilai menjelaskan proses Guru dalam memasukkan dan melihat nilai santri. Proses dimulai ketika Guru membuka menu Nilai. Sistem kemudian menampilkan halaman pengelolaan nilai, lalu Guru memilih mata pelajaran dan santri yang akan diberikan nilai.

Setelah data dipilih, Guru memasukkan nilai santri ke dalam sistem. Selanjutnya, sistem memproses perubahan dan mengirimkan data nilai ke database untuk disimpan. Setelah penyimpanan berhasil, sistem menampilkan hasil nilai yang telah diperbarui. Guru kemudian dapat melihat hasil tersebut untuk memastikan bahwa nilai santri telah tercatat dengan benar. Fitur ini membantu proses pengelolaan nilai menjadi lebih teratur dan memudahkan pemantauan hasil belajar santri.

#### 2.7.3.9 Activity Diagram Lihat Jadwal Mengajar

[TIDAK TERBACA]

Activity Diagram Lihat Jadwal Mengajar menggambarkan proses Guru dalam melihat jadwal mengajar melalui Sistem Informasi TQA Darussalam. Proses dimulai ketika Guru membuka menu Jadwal. Sistem kemudian menampilkan halaman jadwal dan mengambil data jadwal yang diperlukan dari database.

Database mencari data jadwal yang sesuai dan mengirimkannya kembali kepada sistem. Setelah data diterima, sistem menampilkan jadwal mengajar kepada Guru. Guru kemudian dapat melihat informasi jadwal yang tersedia sebagai pedoman dalam melaksanakan kegiatan pembelajaran.

Fitur ini bertujuan untuk memudahkan Guru memperoleh informasi jadwal mengajar secara cepat dan terstruktur.

#### 2.7.3.10 Activity Diagram Cetak Laporan Absensi oleh Guru

[TIDAK TERBACA]

Activity diagram cetak laporan absensi oleh guru menggambarkan proses guru mencetak laporan kehadiran santri. Proses dimulai ketika guru membuka menu laporan, kemudian sistem menampilkan menu laporan. Guru memilih jenis laporan absensi dan sistem menampilkan laporan sesuai pilihan tersebut. Selanjutnya, guru memeriksa laporan dan menekan tombol cetak. Sistem memproses pencetakan serta menampilkan hasilnya. Setelah pencetakan selesai, guru menerima hasil cetak laporan absensi.

#### 2.7.3.11 Activity Diagram Cetak Laporan Absensi dan Nilai oleh Admin

[TIDAK TERBACA]

Activity diagram cetak laporan absensi dan nilai oleh admin menggambarkan proses admin mencetak laporan absensi maupun nilai santri. Admin membuka menu laporan, kemudian sistem menampilkan pilihan laporan. Admin memilih jenis laporan yang diperlukan, yaitu laporan absensi atau laporan nilai. Sistem menampilkan laporan sesuai pilihan admin untuk diperiksa sebelum dicetak. Setelah admin menekan tombol cetak, sistem memproses pencetakan dan menampilkan hasilnya. Proses berakhir setelah admin menerima hasil cetak laporan.

### 2.7.4 Sequence Diagram

#### 2.7.4.1 Sequence Diagram Login

[TIDAK TERBACA]

Sequence diagram login menggambarkan urutan interaksi antara pengguna dan komponen sistem dalam proses masuk ke Sistem Informasi TQA Darussalam. Proses dimulai ketika pengguna membuka halaman login dan memasukkan email serta password. Dashboard meneruskan permintaan login ke controller untuk diproses oleh sistem. Sistem kemudian memeriksa kesesuaian data yang dimasukkan dengan data pengguna pada database.

Jika data sesuai, sistem memberikan respons bahwa login berhasil dan pengguna diarahkan ke halaman utama sesuai hak aksesnya. Namun, apabila data tidak sesuai, sistem menampilkan pesan kesalahan dan pengguna diminta memasukkan data login kembali.

#### 2.7.4.2 Sequence Diagram Kelola User

Sequence diagram kelola user menggambarkan interaksi antara admin, dashboard, controller, sistem, dan database dalam proses pengelolaan data pengguna. Proses dimulai ketika admin membuka menu kelola user, kemudian dashboard meminta data pengguna melalui controller dan sistem. Sistem mengambil data dari database, lalu mengirimkan hasilnya kembali melalui controller dan dashboard untuk ditampilkan kepada admin. Selanjutnya, admin memilih tindakan yang akan dilakukan, yaitu menambah, mengubah, atau menghapus data user. Setelah admin menyimpan perubahan, sistem memproses permintaan tersebut dan memperbarui data pada database. Hasil perubahan kemudian ditampilkan kembali melalui dashboard sehingga admin dapat memastikan bahwa data pengguna telah diperbarui.

#### 2.7.4.3 Sequence Diagram Kelola Akademik

[TIDAK TERBACA]

Sequence diagram kelola akademik menggambarkan urutan interaksi antara admin, dashboard, controller, sistem, dan database dalam proses pengelolaan data akademik. Proses dimulai ketika admin membuka menu kelola akademik. Dashboard kemudian mengirimkan permintaan data kepada controller untuk diproses oleh sistem. Sistem mengambil data akademik dari database dan mengirimkannya kembali agar dapat ditampilkan kepada admin. Setelah itu, admin memilih jenis pengelolaan yang dilakukan, yaitu menambah, mengubah, atau menghapus mata pelajaran maupun membuat kelas dan menentukan kapasitasnya. Admin kemudian menekan tombol simpan, sehingga perubahan diteruskan ke controller dan sistem untuk disimpan ke database. Setelah penyimpanan berhasil, sistem mengirimkan hasil perubahan kembali kepada dashboard untuk ditampilkan kepada admin.

#### 2.7.4.4 Sequence Diagram Cetak Barcode Santri

[TIDAK TERBACA]

Sequence diagram cetak barcode santri menggambarkan urutan interaksi antara admin, dashboard, controller, sistem, dan database dalam proses pencetakan barcode santri. Proses dimulai ketika admin membuka menu kelola user, kemudian dashboard mengirimkan permintaan data santri kepada controller. Controller meneruskan permintaan tersebut ke sistem untuk mengambil data dari database. Setelah data santri diterima, dashboard menampilkan daftar santri yang tersedia. Admin selanjutnya memilih santri yang akan dicetak barcodenya dan menekan fitur print. Permintaan pencetakan diteruskan melalui dashboard dan controller untuk diproses oleh sistem. Sistem membuat barcode dan mengirimkan hasil pemrosesan kembali melalui controller dan dashboard hingga barcode berhasil dicetak dan diterima oleh admin.

#### 2.7.4.5 Sequence Diagram Kelola Schedule

[TIDAK TERBACA]

Sequence diagram kelola schedule menggambarkan urutan interaksi antara guru dan komponen sistem dalam pengelolaan subbab atau materi pembelajaran pada Sistem Informasi TQA Darussalam. Proses dimulai ketika guru membuka menu schedule atau subbab pelajaran melalui dashboard. Dashboard mengirimkan permintaan data kepada controller, kemudian sistem mengambil data yang diperlukan dari database. Data tersebut dikembalikan kepada dashboard agar dapat ditampilkan kepada guru. Selanjutnya, guru memilih kelas atau jadwal yang sesuai dan memasukkan maupun memperbarui subbab materi pembelajaran. Setelah guru menyimpan perubahan, sistem memproses permintaan tersebut dan menyimpan data ke database. Hasil perubahan kemudian ditampilkan kembali kepada guru melalui dashboard.

#### 2.7.4.6. Sequence Diagram Lihat Jadwal Mengajar

[TIDAK TERBACA]

Sequence diagram lihat jadwal mengajar menggambarkan interaksi antara guru, dashboard, controller, sistem, dan database dalam proses menampilkan jadwal mengajar. Proses dimulai ketika guru membuka menu jadwal mengajar melalui dashboard. Dashboard mengirimkan permintaan data jadwal kepada controller, kemudian sistem memproses permintaan tersebut dan mengambil data yang diperlukan dari database. Setelah data jadwal berhasil diperoleh, sistem mengirimkan hasilnya kembali melalui controller dan dashboard. Selanjutnya, dashboard menampilkan jadwal mengajar kepada guru. Dengan adanya proses ini, guru dapat melihat jadwal yang telah ditentukan sebagai pedoman dalam melaksanakan kegiatan pembelajaran.

#### 22.7.4.7. Sequence Diagram Kelola Absensi

[TIDAK TERBACA]

Sequence diagram kelola absensi oleh admin menggambarkan urutan interaksi antara admin, dashboard, controller, sistem, dan database dalam proses pencatatan kehadiran santri. Proses dimulai ketika guru membuka menu absensi, kemudian dashboard menampilkan menu tersebut. Admin memilih kelas dan jadwal yang akan digunakan sebelum melakukan pencatatan kehadiran. Pada tahap ini, terdapat dua metode absensi yang dapat digunakan, yaitu memindai barcode santri atau memilih santri dan menentukan status kehadirannya secara manual. Setelah absensi dilakukan, dashboard mengirimkan data kepada controller untuk diteruskan ke sistem. Sistem memproses data dan menyimpannya ke database. Setelah database memberikan konfirmasi penyimpanan, hasil absensi diteruskan kembali melalui controller dan dashboard untuk ditampilkan kepada admin.

#### 2.7.4.8. Sequence Diagram Kelola Nilai

[TIDAK TERBACA]

Sequence diagram kelola nilai menggambarkan urutan interaksi antara guru, dashboard, controller, sistem, dan database dalam proses pengelolaan nilai santri. Proses dimulai ketika guru membuka menu nilai pada dashboard. Sistem kemudian mengambil data nilai yang diperlukan dari database melalui controller untuk ditampilkan kepada guru. Selanjutnya, guru memilih mata pelajaran dan santri yang akan dinilai, lalu memasukkan atau memperbarui nilai berdasarkan hasil pembelajaran. Setelah guru menyimpan data, dashboard mengirimkan permintaan perubahan nilai kepada controller. Sistem memproses permintaan tersebut dan menyimpan data ke database. Setelah penyimpanan berhasil, sistem mengirimkan hasil perubahan melalui controller dan dashboard sehingga guru dapat melihat data nilai yang telah diperbarui.

Sequence diagram kelola laporan absensi dan nilai menggambarkan urutan interaksi antara admin, dashboard, controller, sistem, dan database dalam proses melihat laporan santri. Proses dimulai ketika admin membuka menu kelola laporan, kemudian dashboard menampilkan menu laporan. Admin memilih jenis laporan yang ingin dilihat, yaitu laporan absensi atau laporan nilai. Setelah pilihan diterima, dashboard mengirimkan permintaan laporan kepada controller untuk diteruskan ke sistem. Sistem kemudian meminta data yang diperlukan dari database. Database mencari data sesuai permintaan dan mengirimkannya kembali kepada sistem. Selanjutnya, data laporan diteruskan melalui controller dan dashboard untuk ditampilkan kepada admin. Dengan demikian, admin dapat melihat informasi absensi maupun nilai santri sesuai jenis laporan yang dipilih.

#### 2.7.4.10. Sequence Diagram Cetak Laporan Absensi oleh Guru

Sequence diagram cetak laporan absensi oleh guru menggambarkan urutan interaksi antara guru dan komponen sistem dalam proses pencetakan laporan kehadiran santri. Proses dimulai ketika guru membuka menu laporan melalui dashboard. Sistem menampilkan menu laporan, kemudian guru memilih jenis laporan absensi yang ingin dicetak. Dashboard mengirimkan permintaan laporan kepada controller untuk diproses oleh sistem. Sistem mengambil data absensi yang diperlukan dari database dan mengembalikannya agar laporan dapat ditampilkan kepada guru. Setelah guru memeriksa laporan dan menekan tombol cetak, sistem memproses permintaan pencetakan dan menghasilkan laporan absensi.

Hasil pencetakan kemudian ditampilkan atau diberikan kepada guru untuk digunakan sebagai dokumentasi kehadiran santri.

#### 2.7.4.11. Sequence Diagram Cetak Laporan Absensi dan Nilai oleh Admin

[TIDAK TERBACA]

Sequence diagram cetak laporan absensi dan nilai oleh admin menggambarkan urutan interaksi antara admin dan komponen sistem dalam proses pencetakan laporan. Proses dimulai ketika admin membuka menu laporan melalui dashboard. Admin kemudian memilih jenis laporan yang dibutuhkan, yaitu laporan absensi atau laporan nilai. Dashboard meneruskan permintaan tersebut kepada controller untuk diproses oleh sistem. Sistem mengambil data yang sesuai dari database dan mengirimkan hasilnya kembali agar laporan dapat ditampilkan kepada admin. Setelah memeriksa laporan, admin menekan tombol cetak.

Sistem selanjutnya memproses permintaan pencetakan dan menghasilkan laporan sesuai pilihan admin. Proses berakhir setelah hasil cetak laporan tersedia dan diterima oleh admin.

#### 2.7.4.12. Sequence Diagram Logout

Sequence diagram logout menggambarkan urutan interaksi antara pengguna dan komponen sistem dalam proses keluar dari Sistem Informasi TQA Darussalam. Proses dimulai ketika pengguna memilih menu logout pada dashboard. Dashboard mengirimkan permintaan logout kepada controller untuk diproses oleh sistem. Sistem kemudian mengakhiri sesi pengguna yang sedang aktif agar akses ke halaman utama tidak lagi menggunakan sesi tersebut. Setelah proses logout selesai, sistem mengirimkan respons melalui controller dan dashboard. Pengguna selanjutnya diarahkan kembali ke halaman login. Dengan demikian, proses penggunaan sistem berakhir dan pengguna harus melakukan login kembali apabila ingin mengakses sistem.

Catatan penting, bestie: penjelasan ini mengikuti fungsi diagram yang sudah kita bahas. Pastikan gambar Sequence Diagram Login, Kelola User, Kelola Schedule, Lihat Jadwal Mengajar, Kelola Nilai, Cetak Laporan Absensi oleh Guru, Cetak Laporan Absensi dan Nilai oleh Admin, serta Logout memang memiliki alur yang sesuai dengan paragraf masing-masing. Khusus gambar yang kamu kirim dengan judul “sd Kelola Laporan Absensi & Nilai” tetapi aktornya Guru dan prosesnya mencatat kehadiran, judulnya sebaiknya diubah menjadi “sd Kelola Absensi oleh Guru” agar tidak tertukar dengan diagram laporan.

### 2.7.5 Entity Relationship Diagram (ERD)

[TIDAK TERBACA]

Entity Relationship Diagram (ERD) merupakan rancangan yang menggambarkan hubungan antarentitas atau tabel dalam suatu sistem basis data. Pada Sistem Informasi TQA Darussalam, ERD digunakan untuk menjelaskan struktur database yang mendukung proses pengelolaan data pengguna, ruangan, kelas, santri, jadwal pembelajaran, absensi, dan penilaian santri.

Dalam rancangan ERD ini terdapat 10 entitas utama, yaitu USER, RUANGAN, KELAS, SANTRI, JADWAL, MATA_PELAJARAN, ABSENSI, ABSENSI_GURU, NILAI, dan PASSWORD_RESETS.

Setiap entitas memiliki atribut yang digunakan untuk menyimpan informasi sesuai dengan kebutuhan sistem. Selain itu, setiap tabel memiliki Primary Key (PK) sebagai identitas unik data, sedangkan Foreign Key (FK) digunakan untuk menghubungkan satu tabel dengan tabel lainnya.

#### 1. Penjelasan Setiap Entitas

1. **Tabel USER**

   Tabel USER digunakan untuk menyimpan data pengguna yang dapat mengakses sistem, baik Admin maupun Guru. Tabel ini memiliki atribut seperti ID User, Nama, Email, Password, Role, Status, NIP/NIK, dan Jenis Kelamin. Atribut Role digunakan untuk membedakan hak akses antara Admin dan Guru. Tabel USER memiliki hubungan one-to-many (1:N) dengan tabel JADWAL, yaitu satu Guru dapat memiliki lebih dari satu jadwal pembelajaran.

2. **Tabel RUANGAN**

   Tabel RUANGAN digunakan untuk menyimpan informasi mengenai ruangan yang tersedia di TQA Darussalam. Atributnya meliputi ID Ruangan, Nama Ruangan, Keterangan, dan Status. Tabel RUANGAN berhubungan dengan tabel KELAS melalui atribut Ruangan_id. Satu ruangan dapat digunakan oleh beberapa kelas sesuai dengan pengaturan sistem.

3. **Tabel KELAS**

   Tabel KELAS berfungsi untuk menyimpan informasi kelas yang digunakan dalam kegiatan pembelajaran. Atribut yang terdapat di dalamnya yaitu ID Kelas, Ruangan_id, Nama Kelas, Kapasitas, Status, dan Guru_id. Tabel ini memiliki hubungan dengan tabel RUANGAN, SANTRI, dan JADWAL. Satu kelas dapat memiliki banyak santri serta dapat memiliki beberapa jadwal pembelajaran.

4. **Tabel SANTRI**

   Tabel SANTRI digunakan untuk menyimpan data santri yang terdaftar di TQA Darussalam. Atributnya meliputi ID Santri, Kelas_id, NIS, Nama_Santri, Jenis_Kelamin, dan Status. Setiap santri terhubung dengan satu kelas melalui atribut Kelas_id. Tabel SANTRI juga berhubungan dengan tabel ABSENSI dan NILAI untuk mencatat kehadiran serta hasil belajar santri.

5. **Tabel JADWAL**

   Tabel JADWAL digunakan untuk menyimpan informasi mengenai jadwal kegiatan pembelajaran. Atributnya meliputi ID Jadwal, Kelas_id, Mapel_id, Guru_id, Hari, Jam_Mulai, Jam_Selesai, Pertemuan_ke, Status, dan Sub_materi. Tabel ini memiliki hubungan dengan tabel KELAS, MATA_PELAJARAN, dan USER. Selain itu, tabel JADWAL menjadi penghubung dengan tabel ABSENSI dan ABSENSI_GURU untuk mendukung pencatatan kehadiran santri dan guru.

6. **Tabel MATA_PELAJARAN**

   Tabel MATA_PELAJARAN digunakan untuk menyimpan informasi mata pelajaran yang diajarkan kepada santri. Atributnya terdiri dari ID Mapel, Nama_Mapel, Deskripsi, dan Status. Tabel ini berhubungan dengan tabel JADWAL dan NILAI. Satu mata pelajaran dapat digunakan dalam beberapa jadwal pembelajaran dan memiliki banyak catatan nilai santri.

7. **Tabel ABSENSI**

   Tabel ABSENSI digunakan untuk mencatat kehadiran santri dalam setiap kegiatan pembelajaran. Atributnya meliputi ID Absensi, Santri_id, Jadwal_id, Tanggal, dan Status. Tabel ini memiliki hubungan dengan tabel SANTRI dan JADWAL. Dengan adanya tabel ini, sistem dapat menyimpan riwayat kehadiran setiap santri berdasarkan jadwal dan tanggal pembelajaran.

8. **Tabel ABSENSI_GURU**

   Tabel ABSENSI_GURU digunakan untuk mencatat kehadiran guru dalam melaksanakan kegiatan pembelajaran. Atributnya terdiri dari ID Absensi Guru, Jadwal_id, Tanggal, Jam_Masuk, Jam_Keluar, Status, dan Pertemuan_ke. Tabel ini memiliki hubungan dengan tabel JADWAL sehingga kehadiran guru dapat dicatat berdasarkan jadwal pembelajaran yang dilaksanakan.

9. **Tabel NILAI**

   Tabel NILAI digunakan untuk menyimpan hasil penilaian atau evaluasi belajar santri. Atributnya meliputi ID Nilai, Mapel_id, Santri_id, Nilai_Angka, dan Status_Lulus. Tabel ini berhubungan dengan tabel SANTRI dan MATA_PELAJARAN. Melalui tabel ini, sistem dapat menyimpan nilai setiap santri berdasarkan mata pelajaran yang diikuti.

### 2.7.6 DFD Level 0

[TIDAK TERBACA]

Data Flow Diagram (DFD) Level 0 atau Diagram Konteks merupakan gambaran umum mengenai aliran data yang terjadi antara pengguna dengan Sistem Informasi TQA Darussalam. Diagram ini menjelaskan bagaimana sistem menerima data dari pengguna, mengolah data tersebut, serta memberikan informasi sesuai dengan kebutuhan masing-masing pengguna.

Pada DFD Level 0 Sistem Informasi TQA Darussalam terdapat dua entitas eksternal yang berinteraksi dengan sistem, yaitu Admin dan Guru. Kedua entitas tersebut memiliki hak akses dan tugas yang berbeda dalam menggunakan sistem.

#### 1. Admin

Admin merupakan pengguna yang memiliki tanggung jawab dalam mengelola data utama pada Sistem Informasi TQA Darussalam. Admin dapat memasukkan, mengubah, menghapus, dan melihat data yang terdapat di dalam sistem.

Data yang dikelola oleh Admin meliputi:

- Data pengguna, yaitu akun Admin dan Guru.
- Data ruangan yang digunakan untuk kegiatan pembelajaran.
- Data kelas dan kapasitas kelas.
- Data santri yang terdaftar di TQA Darussalam.
- Data mata pelajaran.
- Data jadwal pembelajaran.

Selain mengelola data tersebut, Admin juga dapat menerima informasi mengenai data yang telah tersimpan di dalam sistem.

#### 2. Guru

Guru merupakan pengguna yang bertugas melaksanakan kegiatan pembelajaran serta melakukan pencatatan aktivitas pembelajaran melalui sistem. Guru dapat mengakses informasi yang berkaitan dengan kegiatan mengajar.

Aktivitas Guru dalam sistem meliputi:

- Melakukan login untuk mengakses sistem.
- Melihat jadwal pembelajaran.
- Melihat informasi data santri.
- Menginput dan mencatat absensi santri.
- Mencatat kehadiran Guru berdasarkan jadwal pembelajaran.
- Menginput dan mengelola nilai santri.

Data yang dimasukkan oleh Guru akan diterima dan diproses oleh sistem sehingga dapat disimpan dan ditampilkan kembali sebagai informasi.

#### 3. Sistem Informasi TQA Darussalam

Sistem Informasi TQA Darussalam merupakan proses utama yang menghubungkan Admin dan Guru. Sistem berfungsi menerima data dari kedua pengguna, memproses permintaan sesuai dengan hak akses masing-masing, serta memberikan informasi yang dibutuhkan.

Sistem juga berfungsi untuk membantu pengelolaan data santri, kelas, ruangan, mata pelajaran, jadwal, absensi, dan nilai agar lebih terstruktur dan mudah diakses.

### 2.7.7 Class Diagram

[TIDAK TERBACA]

Class Diagram SIMAK TQA Darussalam menggambarkan struktur sistem yang terdiri dari 12 kelas, yaitu Admin, User, Guru, Ruangan, Kelas, Jadwal, MataPelajaran, Santri, Absensi, AbsensiGuru, dan Nilai. Setiap kelas memiliki atribut dan method yang menggambarkan data serta fungsi yang dapat dilakukan dalam sistem. Kelas User berfungsi menyimpan informasi pengguna dan menyediakan fitur login serta logout. Admin memiliki fungsi untuk mengelola pengguna, data akademik, jadwal, mencetak QR Santri, serta melihat dan mencetak laporan. Sementara itu, Guru memiliki fungsi untuk melihat jadwal, mengelola absensi, mencatat absensi guru, mengelola nilai, dan mengelola subbab pembelajaran.

Kelas Ruangan digunakan untuk menyimpan informasi ruangan, sedangkan kelas Kelas menyimpan data kelas dan kapasitas santri. Kelas Jadwal mengatur jadwal pembelajaran berdasarkan kelas, mata pelajaran, guru, hari, dan waktu pembelajaran. Kelas MataPelajaran menyimpan informasi mata pelajaran yang digunakan dalam kegiatan akademik.

Kelas Santri menyimpan data peserta didik, termasuk identitas dan kelasnya. Kelas Absensi digunakan untuk mencatat kehadiran santri, sedangkan AbsensiGuru digunakan untuk mencatat kehadiran guru berdasarkan jadwal. Kelas Nilai berfungsi menyimpan nilai santri berdasarkan mata pelajaran.

Hubungan antar kelas menunjukkan keterkaitan data dalam sistem, seperti satu kelas memiliki banyak santri dan jadwal, satu guru dapat mengampu beberapa jadwal, serta satu santri dapat memiliki banyak catatan absensi dan nilai. Dengan demikian, Class Diagram ini menjadi gambaran struktur data dan hubungan antarobjek yang mendukung proses pengelolaan akademik pada SIMAK TQA Darussalam.

## 2.8 Rancangan Antarmuka (UI/UX Design)

### 1. Halaman Login

[TIDAK TERBACA]

Halaman login adalah halaman pertama yang muncul saat pengguna ingin masuk ke Sistem Informasi Akademik TQA Darussalam. Tampilannya dibuat sederhana dan rapi dengan kombinasi warna hijau tua dan putih sebagai identitas TQA Darussalam. Bagian kiri berisi logo, slogan “Ilmu, Akhlak, Prestasi”, dan ilustrasi masjid. Bagian kanan berisi formulir dengan kolom email dan password, fitur untuk menampilkan atau menyembunyikan password, tautan “Lupa Password?”, dan tombol Login. Pengguna juga bisa masuk lewat akun Google, atau klik “Daftar Sekarang” jika belum punya akun. Dengan halaman ini, sistem bisa memastikan hanya pengguna terdaftar yang dapat mengakses fitur di dalamnya.

### 2. Halaman Registrasi (Daftar Akun)

[TIDAK TERBACA]

Halaman registrasi dipakai pengguna baru untuk membuat akun sebelum menggunakan sistem. Desainnya dibuat sama dengan halaman login (warna, logo, slogan, dan ilustrasi masjid) supaya tampilannya konsisten. Formulir pendaftaran berisi nama lengkap, email, password, dan konfirmasi password, dan kedua kolom password punya fitur tampil atau sembunyikan. Ada juga kotak centang persetujuan terhadap Syarat dan Ketentuan serta Kebijakan Privasi yang harus dicentang sebelum mendaftar. Setelah semua terisi, pengguna menekan tombol Daftar, dan jika sudah punya akun bisa langsung ke tautan “Login di Sini”.

### 3. Halaman Dashboard Admin

[TIDAK TERBACA]

Dashboard admin adalah halaman utama yang tampil setelah admin berhasil login. Di sisi kiri ada sidebar hijau tua berisi logo, informasi akun, dan menu Dashboard, Kelola User, Mata Pelajaran, Kelola Kelas, Kelola Jadwal, Laporan, dan Logout. Di bagian atas ada tanggal, ikon notifikasi, serta nama dan email admin. Bagian utama menampilkan ringkasan data, yaitu 92 santri, 6 guru, 4 kelas, dan 3 mata pelajaran. Di bawahnya ada tabel “Jadwal Hari Ini” berisi waktu, kelas, mata pelajaran, guru, dan status kegiatan (Berlangsung, Akan Datang, atau Selesai). Jadi admin bisa memantau kondisi akademik dalam satu halaman.

### 4. Halaman Kelola User

[TIDAK TERBACA]

Halaman ini dipakai admin untuk mengelola semua data pengguna, yang dibagi menjadi tiga kategori: Santri, Guru, dan Admin. Di bagian atas ada tombol tambah pengguna, kolom pencarian berdasarkan nama, dan filter berdasarkan kelas dan status. Data ditampilkan dalam tabel yang kolomnya menyesuaikan kategori.

Tabel santri memuat nama, kelas, status, dan QR Barcode yang bisa dilihat dan dicetak. Tabel guru dan admin memuat nama, jenis kelamin, email, dan status akun, dan khusus admin ada kolom role (Super Admin atau Admin). Setiap baris punya tombol edit dan hapus, status akun ditandai Aktif atau Nonaktif, dan ada pagination di bawah tabel untuk data yang banyak.

### 5. Deskripsi Kelola Mata Pelajaran

[TIDAK TERBACA]

Halaman ini dipakai admin untuk mengatur mata pelajaran yang ada di TQA Darussalam. Admin bisa melihat daftar mata pelajaran beserta deskripsi dan status keaktifannya, mencari mata pelajaran lewat kolom pencarian, menambah data baru, mengubah data lewat tombol edit, dan menghapus data lewat tombol hapus. Contoh mata pelajaran yang tampil adalah Tahsin, Tafsir, dan Tahfiz.

### 6. Deskripsi Halaman Kelola Kelas

[TIDAK TERBACA]

Halaman ini dipakai admin untuk mengatur data kelas dan ruangan belajar, dan terbagi menjadi dua menu, yaitu Kelas dan Ruangan. Menu Kelas menampilkan nama kelas, ruangan yang dipakai, kapasitas, jumlah santri, dan status ketersediaan. Menu Ruangan menampilkan nomor, nama ruangan, keterangan lokasi, dan status ketersediaan. Di kedua menu, admin bisa mencari, menambah, mengedit, dan menghapus data. Status “Tersedia” dan “Tidak Tersedia” membantu admin langsung tahu kondisi kelas atau ruangan.

### 7. Halaman Kelola Jadwal (Daftar Kelas)

[TIDAK TERBACA]

Halaman ini adalah tampilan awal menu Kelola Jadwal, berisi seluruh kelas yang ada di TQA Darussalam. Setiap kelas menampilkan nama, kapasitas, jumlah santri, lokasi belajar, dan status pengaturan jadwal, sehingga admin tahu kelas mana yang sudah dan belum punya jadwal. Admin bisa mencari kelas lewat kolom pencarian, lalu menekan tombol “Atur Jadwal” pada kelas yang dipilih.

### 8. Halaman Pengaturan Jadwal & Halaman Daftar Pertemuan

[TIDAK TERBACA]

Setelah memilih kelas, admin masuk ke halaman pengaturan jadwal. Di sini admin memilih guru pengajar dan menentukan tanggal mulai, tanggal selesai, serta jumlah pertemuan. Lewat fitur “Generate Jadwal”, sistem membuat jadwal pertemuan otomatis berdasarkan data tersebut. Hasilnya muncul di tabel berisi hari, waktu, mata pelajaran, dan guru, yang masih bisa ditambah, diubah, atau dihapus. Hasil jadwal lalu tampil di halaman daftar pertemuan, yang menunjukkan periode belajar, total pertemuan, sisa pertemuan, serta tabel nomor pertemuan, tanggal, hari, waktu, mata pelajaran, guru, dan submateri. Tombol Detail di tiap baris menampilkan informasi pertemuan yang lebih lengkap. Ketiga halaman ini saling terhubung, mulai dari memilih kelas, mengatur jadwal, sampai melihat daftar pertemuan.

### 9. Halaman Absensi Santri (Admin)

[TIDAK TERBACA]

Halaman ini dipakai admin untuk melihat rekap kehadiran santri. Di bagian atas ada filter Kelas, Mata Pelajaran, Tahun, dan Semester, lalu tombol “Tampilkan” untuk memunculkan datanya. Admin juga bisa mencari santri lewat kolom “Cari Nama Santri”. Hasilnya tampil dalam tabel “Daftar Absensi Santri” berisi nomor, nama santri, kelas, dan jumlah Hadir, Izin, Sakit, serta Alpha. Setiap baris punya tombol Detail untuk melihat kehadiran lebih rinci. Tombol Export dipakai untuk mengunduh rekap, dan pagination di bawah tabel memudahkan perpindahan halaman.

### 10. Halaman Kelola laporan

[TIDAK TERBACA]

Halaman ini adalah pintu masuk ke semua laporan di TQA Darussalam. Tampilannya berupa tiga kartu menu, yaitu Absensi Santri, Absensi Guru, dan Nilai, masing-masing dengan ikon, keterangan singkat, dan tombol panah bulat hijau. Dengan tampilan ini, admin bisa memilih jenis laporan yang ingin dibuka dengan sekali klik.

### 11. Halaman Nilai santri

[TIDAK TERBACA]

Halaman ini dipakai admin untuk melihat rekap nilai santri. Seperti halaman absensi santri, admin memilih Kelas, Mata Pelajaran, Tahun, dan Semester, lalu menekan “Tampilkan”. Data muncul di tabel “Daftar Nilai Santri” berisi nomor, nama santri, nilai Tahsin, Tahfiz, dan Tafsir, status, dan aksi. Status ditandai warna, yaitu hijau untuk “Lulus” dan merah untuk “Tidak Lulus”, sehingga santri yang perlu perhatian lebih cepat terlihat. Tombol Detail menampilkan rincian nilai, Export mengunduh laporan, dan pagination mengatur perpindahan halaman.

### 12. Halaman Absensi guru (Admin)

[TIDAK TERBACA]

Halaman ini dipakai admin untuk memantau kehadiran guru. Tampilan awalnya memiliki filter Kelas, Mata Pelajaran, Hari, dan Semester, kolom “Cari Nama Guru”, serta tombol “Tampilkan”. Hasilnya berupa kartu per guru yang memuat nama, hari, kelas, mata pelajaran, dan jam mengajar. Saat kartu dipilih, admin masuk ke halaman detail yang menampilkan profil guru dan tabel kehadiran per pertemuan berisi nomor pertemuan, tanggal, jam, status (Hadir atau Tidak Hadir), dan tombol Detail. Di halaman ini juga ada tombol Export untuk mengunduh data kehadiran guru.

### 13. Halaman Logout Admin

[TIDAK TERBACA]

Saat admin menekan menu Logout, muncul kotak konfirmasi “Apakah Anda Yakin ingin Keluar?” di tengah layar, sementara latar belakangnya dibuat blur agar perhatian tertuju ke kotak tersebut. Ada dua pilihan, tombol kuning “Tidak” untuk membatalkan dan tombol biru “Ya” untuk keluar. Konfirmasi ini mencegah admin keluar dari sistem karena salah klik.

### 14. Halaman Dashboard Guru

[TIDAK TERBACA]

Dashboard guru adalah halaman utama setelah guru login, berisi informasi seputar aktivitas dan jadwal mengajarnya. Sidebar hijau tua memuat logo, informasi akun, dan menu Dashboard, Jadwal Mengajar, Absensi Guru, Kelola Nilai, dan Logout. Bagian atas menampilkan tanggal, notifikasi, dan profil guru. Di bagian utama ada tiga kartu ringkasan, yaitu jadwal mengajar hari ini (2), total mata pelajaran (4), dan jadwal yang sudah selesai (1). Di bawahnya ada tabel “Jadwal Hari Ini” yang memuat waktu, kelas, ruangan, mata pelajaran, dan status (Berlangsung, Belum, atau Selesai), sehingga guru bisa memantau perkembangan jadwal mengajarnya.

### 15. Halaman Jadwal Mengajar Guru

[TIDAK TERBACA]

Halaman ini dipakai guru untuk melihat jadwal sekaligus memulai absensi santri. Tampilan awalnya berupa daftar kelas dengan kolom pencarian. Tiap kartu kelas (misalnya Mutawassit A, Mutawassit B, dan Mubtad’i) menampilkan hari dan tanggal, mata pelajaran, ruangan, jam, serta status “Sedang Berlangsung”, “Selesai”, atau “Belum Dimulai”. Ketika sebuah kelas dipilih, guru masuk ke halaman detail yang berisi informasi kelas, pertemuan ke berapa dari total pertemuan, jumlah santri, dan tabel pertemuan berisi tanggal, submateri, status, serta ikon lihat dan edit. Dari sini guru menekan “Lakukan Absensi” untuk membuka halaman absensi. Halaman tersebut menampilkan QR Code dengan petunjuk “Arahkan kamera ke Barcode Santri untuk melakukan Absensi”, dan di sebelahnya ada dua daftar, yaitu santri yang “Teridentifikasi Hadir” dan santri yang “Tidak Hadir Hari Ini” dengan keterangan Alfa, Izin, atau Sakit. Hasil absensi disimpan lewat tombol “Simpan Absensi” dan bisa diunduh lewat tombol Export.

### 16. Halaman Absensi Guru

[TIDAK TERBACA]

Halaman ini menampilkan rekap kehadiran guru pada kelas yang diampu. Bagian atas berisi ringkasan kelas (nama kelas, mata pelajaran, jam, nama guru, pertemuan ke berapa, dan ruangan), status kelas, serta tombol “Lakukan Absensi”. Di bawahnya ada tabel pertemuan berisi nomor pertemuan, tanggal, jam, dan status kehadiran (Hadir berwarna hijau, Tidak Hadir berwarna merah). Kolom aksi punya ikon mata untuk melihat detail dan ikon pensil untuk mengubah data. Pagination di bawah tabel memudahkan guru melihat pertemuan yang jumlahnya banyak.

### 17. Halaman Kelola Nilai

[TIDAK TERBACA]

Halaman ini dipakai guru untuk memasukkan dan mengelola nilai santri. Tampilan awalnya berupa daftar “Kelas yang diampu” dengan kolom pencarian, dan tiap kartu kelas menampilkan hari, mata pelajaran, dan ruangan. Setelah kelas dipilih, guru masuk ke halaman input nilai yang menampilkan info kelas di bagian atas dan tabel berisi nomor, nama santri, kolom nilai, dan aksi. Nilai bisa diketik langsung atau diatur dengan tombol panah di kolom nilai. Tiap baris punya tombol edit (pensil) dan tombol Simpan, sedangkan tombol “Simpan Semua Nilai” menyimpan seluruh nilai sekaligus.

### 18. Halaman Absensi Manual

[TIDAK TERBACA]

Halaman ini dipakai guru kalau absensi lewat QR Code tidak bisa dilakukan, misalnya santri lupa membawa kartu. Bagian atas menampilkan kelas, mata pelajaran, dan tanggal pertemuan, dan di sampingnya ada tombol Export. Guru bisa mencari santri lewat kolom pencarian, lalu mengisi kehadiran di tabel “Daftar Absensi Santri” dengan memilih salah satu dari Hadir, Izin, Sakit, atau Alpha di tiap baris. Pilihan ditandai titik berwarna agar mudah dibedakan. Ada juga kotak centang “Tandai Hadir Semua” untuk mempercepat input. Setelah selesai, guru menekan “Simpan Absensi”, dan tombol Detail di tiap baris menampilkan keterangan lebih lengkap.

### 19. Halaman Logout Guru

[TIDAK TERBACA]

Sama seperti halaman logout admin, saat guru menekan menu Logout akan muncul kotak konfirmasi “Apakah Anda Yakin ingin Keluar?” dengan latar belakang yang di-blur. Guru bisa memilih “Tidak” (kuning) untuk tetap di sistem atau “Ya” (biru) untuk keluar. Konfirmasi ini mencegah guru keluar secara tidak sengaja, apalagi saat sedang mengisi absensi atau nilai.

---

# BAB III

# IMPLEMENTASI DAN PENGUJIAN

## 3.1 Tujuan Implementasi

Implementasi sistem merupakan tahap penerapan hasil analisis kebutuhan dan perancangan sistem ke dalam bentuk aplikasi yang dapat digunakan oleh pengguna. Pada tahap ini, rancangan Sistem Informasi Manajemen Akademik TQA Darussalam (SIMAK TQA Darussalam) yang telah mulai diwujudkan menjadi sistem informasi berbasis web.

Implementasi SIMAK TQA Darussalam bertujuan untuk menghasilkan sistem yang dapat membantu proses pengelolaan administrasi dan kegiatan akademik di TQA Darussalam secara lebih terstruktur dan terintegrasi. Sistem ini dikembangkan untuk mengurangi ketergantungan terhadap proses pencatatan manual, khususnya dalam pengelolaan data santri, guru, kelas, jadwal pembelajaran, kehadiran, nilai, serta subbab pembelajaran.

Dalam proses implementasinya, sistem dirancang untuk memiliki dua jenis pengguna utama, yaitu Admin dan Guru. Admin memiliki tanggung jawab dalam mengelola data utama sistem, sedangkan Guru menggunakan sistem untuk mendukung kegiatan pembelajaran, melakukan pencatatan kehadiran, mengelola nilai santri, dan melihat jadwal mengajar.

Adapun tujuan implementasi SIMAK TQA Darussalam adalah sebagai berikut:

1. Menerapkan sistem informasi berbasis web untuk mendukung pengelolaan administrasi dan kegiatan akademik TQA Darussalam.
2. Mengimplementasikan fitur pengelolaan data santri, guru, kelas, ruangan, dan mata pelajaran.
3. Menerapkan pengelolaan jadwal pembelajaran serta pembagian guru sesuai dengan kelas yang diampu.
4. Mengimplementasikan QR Code sebagai identitas santri untuk mendukung proses pencatatan kehadiran melalui pemindaian menggunakan kamera.
5. Menyediakan fitur absensi manual sebagai alternatif apabila pemindaian QR Code mengalami kendala.
6. Mengimplementasikan fitur pengelolaan nilai dan subbab pembelajaran yang dapat digunakan oleh Guru.
7. Menyediakan fitur laporan kehadiran dan nilai yang dapat dilihat serta dicetak sesuai dengan hak akses pengguna.
8. Memastikan setiap pengguna dapat mengakses fitur sistem sesuai dengan peran dan tanggung jawab masing-masing.

Dengan adanya implementasi tersebut, SIMAK TQA Darussalam diharapkan dapat menjadi sarana pendukung pengelolaan kegiatan akademik yang lebih efektif, terorganisir, dan mudah digunakan oleh pihak TQA Darussalam.

## 3.2 Pengujian Sistem

Pengujian sistem merupakan tahap yang dilakukan untuk mengetahui apakah fungsi-fungsi yang telah dikembangkan dapat berjalan sesuai dengan kebutuhan yang telah ditentukan. Pengujian dilakukan terhadap fitur-fitur utama SIMAK TQA Darussalam, baik pada bagian Admin maupun Guru.

### 3.2.1 Tujuan Pengujian

Pengujian ini bertujuan untuk menemukan kesalahan atau ketidaksesuaian fungsi pada sistem sehingga dapat dilakukan perbaikan sebelum sistem digunakan oleh pengguna secara langsung. Melalui pengujian, tim memastikan bahwa SIMAK TQA Darussalam berjalan sesuai dengan kebutuhan pengguna (user requirement), memiliki fungsi yang sejalan dengan proses akademik di TQA Darussalam, bebas dari kesalahan fungsional utama, serta siap digunakan oleh Admin dan Guru.

### 3.2.2 Metode Pengujian

Metode pengujian yang digunakan pada sistem ini adalah Black Box Testing dan User Acceptance Test (UAT).

Black Box Testing berfokus pada pengujian fungsi sistem berdasarkan masukan (input) dan keluaran (output) tanpa memeriksa struktur kode program secara langsung. Pengujian dilakukan dengan memberikan beberapa masukan pada setiap fitur, kemudian mengamati apakah sistem menghasilkan keluaran yang sesuai dengan hasil yang diharapkan.

User Acceptance Test (UAT) dilakukan oleh pengguna sistem, yaitu Admin dan Guru, untuk memastikan bahwa sistem telah sesuai dengan kebutuhan operasional di TQA Darussalam. Pelaksanaan dan hasil UAT dibahas pada BAB IV.

### 3.2.3 Objek Pengujian

Adapun bagian sistem yang menjadi objek pengujian meliputi:

1. Pengujian Login, Registrasi, dan Logout

   Pengujian dilakukan untuk memastikan Admin dan Guru dapat masuk ke dalam sistem menggunakan akun yang telah terdaftar, membuat akun melalui halaman registrasi, serta keluar dari sistem dengan aman. Pengujian juga mencakup pemeriksaan terhadap kesalahan email atau password serta kesesuaian hak akses pengguna.

2. Pengujian Dashboard

   Pengujian dilakukan untuk memastikan dashboard Admin dan Guru menampilkan ringkasan data, menu navigasi, serta jadwal hari ini sesuai dengan hak akses masing-masing.

3. Pengujian Pengelolaan Data Pengguna

   Pengujian dilakukan terhadap fitur pengelolaan data santri, Guru, dan Admin. Proses yang diperiksa meliputi penambahan data, penampilan data, perubahan data, penghapusan data, serta pembuatan dan pencetakan QR Code santri.

4. Pengujian Pengelolaan Mata Pelajaran

   Pengujian dilakukan untuk memastikan Admin dapat menambahkan, melihat, mengubah, mencari, dan menghapus data mata pelajaran.

5. Pengujian Pengelolaan Kelas dan Ruangan

   Pengujian dilakukan untuk memastikan Admin dapat menambahkan, melihat, mengubah, dan menghapus data kelas serta ruangan. Selain itu, dilakukan pemeriksaan terhadap pengaturan kapasitas kelas dan jumlah santri.

6. Pengujian Pengelolaan Jadwal

   Pengujian dilakukan untuk memastikan Admin dapat mengatur jadwal pembelajaran, menentukan Guru pengajar, serta mengelola daftar pertemuan.

7. Pengujian Jadwal Mengajar

   Pengujian dilakukan untuk memastikan Guru dapat melihat jadwal mengajar sesuai dengan kelas yang diampu dan dapat memulai proses absensi dari halaman tersebut.

8. Pengujian Absensi Menggunakan QR Code

   Pengujian dilakukan untuk memastikan sistem dapat membaca QR Code santri melalui kamera dan mengenali identitas santri yang sesuai. Setelah QR Code berhasil dipindai, sistem diharapkan dapat mencatat kehadiran santri sesuai dengan jadwal pembelajaran.

9. Pengujian Absensi Manual

   Pengujian dilakukan untuk memastikan Guru dapat mencatat kehadiran santri secara manual dengan memilih status Hadir, Izin, Sakit, atau Alpha. Data yang telah dimasukkan kemudian diperiksa untuk memastikan dapat tersimpan dengan baik.

10. Pengujian Pengelolaan Nilai

    Pengujian dilakukan untuk memastikan Guru dapat memasukkan, mengubah, dan menyimpan nilai santri. Selain itu, diperiksa apakah data nilai dapat ditampilkan kembali dan digunakan dalam laporan akademik.

11. Pengujian Pengelolaan Subbab Pembelajaran

    Pengujian dilakukan untuk memastikan Guru dapat menambahkan dan mengubah subbab (submateri) pada setiap pertemuan, serta subbab tersebut tampil pada daftar pertemuan.

12. Pengujian Laporan dan Pencetakan Absensi serta Nilai

    Pengujian dilakukan untuk memastikan Admin dapat melihat dan mencetak laporan kehadiran serta nilai santri. Guru juga diuji untuk memastikan dapat melihat dan mencetak data kehadiran sesuai dengan hak aksesnya.

13. Pengujian Absensi Guru

    Pengujian dilakukan untuk memastikan Admin dapat memantau rekap kehadiran Guru dan Guru dapat melihat rekap kehadirannya sendiri pada kelas yang diampu.

14. Pengujian Hak Akses Pengguna

    Pengujian dilakukan untuk memastikan Admin dan Guru hanya dapat mengakses halaman sesuai perannya, serta memastikan santri tidak memiliki akun dan tidak dapat masuk ke dalam sistem.

### 3.2.4 Skenario Pengujian Awal

Skenario pengujian disusun berdasarkan fungsi utama sistem dan digunakan sebagai acuan dalam proses pengujian. Setiap skenario memuat ID, nama skenario, deskripsi, langkah uji, data uji, dan hasil yang diharapkan. Kolom Hasil Aktual, Status (Pass/Fail), dan Catatan diisi berdasarkan hasil pelaksanaan pengujian oleh tim Quality Assurance dan dirangkum pada BAB IV (Test Case & Test Result). Hasil pengujian setiap fitur digunakan sebagai bahan evaluasi untuk mengetahui kesesuaian fungsi sistem dengan kebutuhan yang telah dianalisis pada BAB II.

### a. LOGIN, REGISTRASI, DAN LOGOUT (ALL ROLE)

| ID | Nama Skenario | Deskripsi | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status (Pass/Fail) | Catatan |
|---|---|---|---|---|---|---|---|---|
| LOG01 | Akses Halaman Login | Memastikan halaman login dapat dibuka | Buka alamat web SIMAK TQA Darussalam | - | Halaman login tampil lengkap: kolom email dan password, ikon tampil/sembunyikan password, tautan Lupa Password, tombol Login, tombol Login dengan Google, dan tautan Daftar sekarang | | | |
| LOG02 | Login Berhasil (Admin) | Memastikan Admin dapat login | 1. Input email dan password<br>2. Klik Login | Email dan password Admin yang valid | Sistem mengarahkan pengguna ke Dashboard Admin | | | |
| LOG03 | Login Berhasil (Guru) | Memastikan Guru dapat login | 1. Input email dan password<br>2. Klik Login | Email dan password Guru yang valid | Sistem mengarahkan pengguna ke Dashboard Guru | | | |
| LOG04 | Validasi Field Kosong | Memastikan kolom email dan password tidak boleh kosong | 1. Kosongkan semua kolom<br>2. Klik Login | - | Login tidak diproses dan sistem menampilkan pesan bahwa kolom wajib diisi | | | |
| LOG05 | Email Tidak Terdaftar | Me Memastikan sistem menolak akun yang belum terdaftar | 1. Input email yang tidak terdaftar<br>2. Klik Login | Email tidak terdaftar, password bebas | Login ditolak dan muncul pesan akun tidak ditemukan | | | |
| LOG06 | Password Salah | Memastikan sistem menolak password yang salah | 1. Input email yang benar dan password yang salah<br>2. Klik Login | Email valid, password salah | Login ditolak dan muncul pesan email atau password salah | | | |
| LOG07 | Format Email Tidak Valid | Memastikan format email divalidasi | 1. Input email tanpa tanda @<br>2. Klik Login | Email tanpa @ | Sistem menampilkan pesan format email tidak valid | | | |
| LOG08 | Tampilkan/Sembunyikan Password | Memastikan ikon mata pada kolom password berfungsi | 1. Ketik password<br>2. Klik ikon mata | Password bebas | Password terlihat atau tersembunyi sesuai aksi pengguna | | | |
| LOG09 | Login dengan Akun Google | Memastikan login melalui akun Google berfungsi | 1. Klik tombol masuk dengan Google<br>2. Pilih akun Google | Akun Google yang sudah terdaftar di sistem | Pengguna masuk dan diarahkan ke dashboard sesuai role | | | |
| LOG10 | Lupa Password | Memastikan tautan Lupa Password dapat digunakan | Klik tautan Lupa Password | - | Sistem menampilkan halaman atau formulir pemulihan password | | | |
| LOG11 | Pengalihan Role Setelah Login | Memastikan setiap role diarahkan ke dashboard yang benar | 1. Login sebagai Admin<br>2. Logout lalu login sebagai Guru | Akun Admin dan akun Guru | Admin masuk ke Dashboard Admin dan Guru masuk ke Dashboard Guru | | | |
| REG01 | Akses Halaman Registrasi | Memastikan halaman registrasi dapat dibuka | Klik tautan Daftar Sekarang | - | Formulir registrasi tampil: nama lengkap, email, password, konfirmasi password, kotak persetujuan, dan tombol Daftar | | | |
| REG02 | Registrasi Berhasil | Memastikan akun baru dapat dibuat | 1. Isi seluruh kolom dengan data valid<br>2. Centang persetujuan Syarat dan Ketentuan<br>3. Klik Daftar | Nama, email baru, password dan konfirmasi password yang sama | Akun tersimpan dan pengguna diarahkan ke halaman login disertai pesan berhasil | | | |
| REG03 | Konfirmasi Password Tidak Sama | Memastikan password dan konfirmasi password harus sama | 1. Isi password dan konfirmasi password yang berbeda<br>2. Klik Daftar | Password dan konfirmasi berbeda | Registrasi ditolak dan muncul pesan konfirmasi password tidak sesuai | | | |
| REG04 | Persetujuan Tidak Dicentang | Memastikan registrasi memerlukan persetujuan | 1. Isi seluruh kolom dengan data valid<br>2. Biarkan kotak persetujuan kosong<br>3. Klik Daftar | Data registrasi valid | Registrasi tidak dapat diproses sebelum kotak persetujuan dicentang | | | |
| REG05 | Email Sudah Terdaftar | Memastikan email tidak dapat digunakan dua kali | 1. Isi formulir dengan email yang sudah terdaftar<br>2. Klik Daftar | Email yang sudah terdaftar | Registrasi ditolak dan muncul pesan email sudah digunakan | | | |
| OUT01 | Konfirmasi Logout | Memastikan konfirmasi muncul saat logout | Klik menu Logout | - | Muncul kotak konfirmasi “Apakah Anda Yakin ingin Keluar?” dengan tombol Tidak dan Ya | | | |
| OUT02 | Batal Logout | Memastikan pengguna dapat membatalkan logout | 1. Klik menu Logout<br>2. Klik tombol Tidak | - | Kotak konfirmasi tertutup dan pengguna tetap berada di dalam sistem | | | |
| OUT03 | Logout Berhasil | Memastikan logout mengakhiri sesi | 1. Klik menu Logout<br>2. Klik tombol Ya | - | Sesi berakhir dan sistem kembali ke halaman login | | | |
| OUT04 | Akses Setelah Logout | Memastikan halaman tidak dapat diakses setelah logout | 1. Lakukan logout<br>2. Klik tombol Back pada browser | - | Sistem tidak menampilkan data dan mengarahkan pengguna ke halaman login | | | |

### b. DASHBOARD (ADMIN DAN GURU)

| ID | Nama Skenario | Deskripsi | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status (Pass/Fail) | Catatan |
|---|---|---|---|---|---|---|---|---|
| DSB01 | Tampilan Dashboard Admin | Memastikan dashboard Admin tampil lengkap | Login sebagai Admin | Akun Admin | Tampil sidebar menu (Dashboard, Kelola User, Mata Pelajaran, Kelola Kelas, Kelola Jadwal, Laporan, Logout), kartu Total Santri, Total Guru, Total Kelas, Mata Pelajaran, dan tabel Jadwal Hari Ini | | | |
| DSB02 | Jadwal Hari Ini (Admin) | Memastikan jadwal hari ini ditampilkan benar | 1. Login sebagai Admin<br>2. Lihat tabel Jadwal Hari Ini | Jadwal hari ini sudah tersimpan | Tabel menampilkan waktu, kelas, mata pelajaran, guru, dan status (Berlangsung, Akan Datang, atau Selesai) sesuai jadwal | | | |
| DSB03 | Tampilan Dashboard Guru | Memastikan dashboard Guru tampil lengkap | Login sebagai Guru | Akun Guru | Tampil sidebar menu (Dashboard, Jadwal Mengajar, Absensi Guru, Kelola Nilai, Logout) dan kartu ringkasan jadwal hari ini, total mata pelajaran, serta jadwal selesai | | | |
| DSB04 | Jadwal Hari Ini (Guru) | Memastikan Guru hanya melihat jadwalnya sendiri | 1. Login sebagai Guru<br>2. Lihat tabel Jadwal Hari Ini | Guru memiliki jadwal hari ini | Tabel hanya menampilkan jadwal milik Guru yang login lengkap dengan kelas, ruangan, mata pelajaran, dan status | | | |
| DSB05 | Navigasi Sidebar | Memastikan menu sidebar berpindah ke halaman yang sesuai | Klik setiap menu pada sidebar | - | Setiap menu membuka halaman sesuai namanya tanpa error | | | |

### c. KELOLA USER (ADMIN)

| ID | Nama Skenario | Deskripsi | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status (Pass/Fail) | Catatan |
|---|---|---|---|---|---|---|---|---|
| USR01 | Akses Halaman Kelola User | Memastikan Admin dapat membuka halaman Kelola User | 1. Login sebagai Admin<br>2. Klik menu Kelola User | Akun Admin | Halaman menampilkan kategori Santri, Guru, Admin, tombol tambah, kolom pencarian, dan filter kelas serta status | | | |
| USR02 | Tampil Data Santri | Memastikan data santri ditampilkan | Buka kategori Santri | - | Tabel menampilkan nomor, nama santri, kelas, jenis kelamin, status, dan Kartu QR setiap santri | | | |
| USR03 | Tambah Data Santri | Memastikan Admin dapat menambah santri | 1. Klik tombol Tambah Santri<br>2. Isi data santri<br>3. Klik Simpan | Data santri baru yang valid | Data tersimpan, muncul di tabel, dan QR Barcode santri dibuat | | | |
| USR04 | Validasi Data Wajib Santri | Memastikan field wajib tidak boleh kosong | 1. Klik tombol tambah pengguna<br>2. Kosongkan field wajib<br>3. Klik Simpan | Field wajib kosong | Data tidak tersimpan dan muncul pesan field wajib diisi | | | |
| USR05 | Ubah Data Santri | Memastikan data santri dapat diubah | 1. Klik tombol edit pada santri<br>2. Ubah data<br>3. Klik Simpan | Perubahan nama atau kelas | Perubahan tersimpan dan tampil pada tabel | | | |
| USR06 | Hapus Data Santri | Memastikan data santri dapat dihapus | 1. Klik tombol hapus pada santri<br>2. Konfirmasi penghapusan | Satu data santri | Data terhapus dan tidak lagi tampil di tabel | | | |
| USR07 | Cari Pengguna | Memastikan pencarian berdasarkan nama berfungsi | Ketik nama pada kolom pencarian | Nama pengguna yang ada | Tabel hanya menampilkan data yang sesuai dengan kata kunci | | | |
| USR08 | Filter Kelas dan Status | Memastikan filter data berfungsi | Pilih filter kelas dan status | Kelas dan status tertentu | Tabel hanya menampilkan santri sesuai filter | | | |
| USR09 | Tambah Data Guru | Memastikan Admin dapat menambah guru | 1. Buka kategori Guru<br>2. Klik tombol tambah pengguna<br>3. Isi data guru<br>4. Klik Simpan | Data guru baru yang valid | Data guru tersimpan dan tampil dengan nama, jenis kelamin, email, dan status akun | | | |
| USR10 | Ubah Status Akun Guru | Memastikan status akun dapat diubah | 1. Klik tombol edit pada guru<br>2. Ubah status menjadi Nonaktif<br>3. Klik Simpan | Status Aktif menjadi Nonaktif | Status akun berubah menjadi Nonaktif pada tabel | | | |
| USR11 | Hapus Data Guru | Memastikan data guru dapat dihapus | 1. Klik tombol hapus pada guru<br>2. Konfirmasi penghapusan | Satu data guru | Data guru terhapus dari tabel | | | |
| USR12 | Tambah Data Admin | Memastikan Admin dapat menambah admin baru beserta role | 1. Buka kategori Admin<br>2. Klik tombol tambah pengguna<br>3. Isi data dan pilih role<br>4. Klik Simpan | Role Super Admin atau Admin | Data admin tersimpan dan kolom role tampil sesuai pilihan | | | |
| USR13 | Login Akun Nonaktif | Memastikan akun nonaktif tidak dapat masuk | 1. Nonaktifkan akun Guru<br>2. Login dengan akun tersebut | Akun Guru berstatus Nonaktif | Login ditolak dan sistem menampilkan pesan akun tidak dapat digunakan | | | |
| USR14 | Lihat QR Barcode Santri | Memastikan QR Barcode santri dapat dilihat | Klik ikon mata pada kolom Kartu QR | Satu data santri | QR Barcode tampil sesuai dengan identitas santri | | | |
| USR15 | Cetak QR Barcode Santri | Memastikan QR Barcode dapat dicetak | Klik ikon printer pada kolom Kartu QR | Satu data santri | Tampil pratinjau cetak berisi QR Barcode santri yang dapat dicetak | | | |

### d. KELOLA MATA PELAJARAN (ADMIN)

| ID | Nama Skenario | Deskripsi | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status (Pass/Fail) | Catatan |
|---|---|---|---|---|---|---|---|---|
| MPL01 | Akses Halaman Mata Pelajaran | Memastikan halaman dapat dibuka | Klik menu Mata Pelajaran | - | Tampil daftar mata pelajaran (misalnya Tahsin, Tafsir, Tahfiz) beserta deskripsi, status keaktifan, dan tombol aksi | | | |
| MPL02 | Tambah Mata Pelajaran | Memastikan Admin dapat menambah mata pelajaran | 1. Klik tombol tambah<br>2. Isi nama, deskripsi, dan status<br>3. Klik Simpan | Data mata pelajaran baru | Data tersimpan dan tampil pada daftar | | | |
| MPL03 | Validasi Nama Kosong | Memastikan nama mata pelajaran wajib diisi | 1. Klik tombol tambah<br>2. Kosongkan nama<br>3. Klik Simpan | Nama kosong | Data tidak tersimpan dan muncul pesan nama wajib diisi | | | |
| MPL04 | Ubah Mata Pelajaran | Memastikan data dapat diubah | 1. Klik tombol edit<br>2. Ubah deskripsi atau status<br>3. Klik Simpan | Perubahan deskripsi | Perubahan tersimpan dan tampil pada daftar | | | |
| MPL05 | Hapus Mata Pelajaran | Memastikan data dapat dihapus | 1. Klik tombol hapus<br>2. Konfirmasi penghapusan | Satu mata pelajaran | Data terhapus dari daftar | | | |
| MPL06 | Cari Mata Pelajaran | Memastikan pencarian berfungsi | Ketik kata kunci pada kolom pencarian | Nama mata pelajaran | Daftar menampilkan data yang sesuai | | | |

### e. KELOLA KELAS DAN RUANGAN (ADMIN)

| ID | Nama Skenario | Deskripsi | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status (Pass/Fail) | Catatan |
|---|---|---|---|---|---|---|---|---|
| KLS01 | Akses Menu Kelas | Memastikan data kelas ditampilkan | 1. Klik menu Kelola Kelas<br>2. Buka tab Kelas | - | Tabel menampilkan nama kelas, ruangan, kapasitas, jumlah santri, dan status ketersediaan | | | |
| KLS02 | Tambah Kelas | Memastikan Admin dapat menambah kelas | 1. Klik tombol tambah<br>2. Isi nama kelas, ruangan, dan kapasitas<br>3. Klik Simpan | Data kelas baru yang valid | Data kelas tersimpan dan tampil pada tabel | | | |
| KLS03 | Validasi Kapasitas Kelas | Memastikan kapasitas hanya menerima angka yang valid | 1. Klik tombol tambah<br>2. Isi kapasitas dengan nilai tidak valid<br>3. Klik Simpan | Kapasitas 0, negatif, atau huruf | Data tidak tersimpan dan muncul pesan kapasitas tidak valid | | | |
| KLS04 | Ubah Kapasitas Kelas | Memastikan kapasitas dapat diubah | 1. Klik tombol edit pada kelas<br>2. Ubah kapasitas<br>3. Klik Simpan | Kapasitas baru yang valid | Kapasitas pada tabel berubah sesuai input | | | |
| KLS05 | Penambahan Santri Melebihi Kapasitas | Memastikan kapasitas kelas dikontrol | Tambahkan santri ke kelas yang sudah penuh | Kelas dengan jumlah santri sama dengan kapasitas | Sistem menolak atau memberi peringatan bahwa kapasitas kelas sudah penuh | | | |
| KLS06 | Hapus Kelas | Memastikan kelas dapat dihapus | 1. Klik tombol hapus pada kelas<br>2. Konfirmasi penghapusan | Satu data kelas | Data kelas terhapus dari tabel | | | |
| KLS07 | Cari Kelas | Memastikan pencarian kelas berfungsi | Ketik kata kunci pada kolom pencarian | Nama kelas | Tabel menampilkan kelas yang sesuai | | | |
| KLS08 | Akses Menu Ruangan | Memastikan data ruangan ditampilkan | Buka tab Ruangan | - | Tabel menampilkan nomor, nama ruangan, keterangan lokasi, dan status ketersediaan | | | |
| KLS09 | Tambah Ruangan | Memastikan Admin dapat menambah ruangan | 1. Klik tombol tambah<br>2. Isi data ruangan<br>3. Klik Simpan | Data ruangan baru | Data ruangan tersimpan dan tampil pada tabel | | | |
| KLS10 | Ubah Status Ruangan | Memastikan status ketersediaan dapat diubah | 1. Klik tombol edit pada ruangan<br>2. Ubah status menjadi Tidak Tersedia<br>3. Klik Simpan | Status Tersedia menjadi Tidak Tersedia | Status ruangan berubah sesuai input | | | |
| KLS11 | Hapus Ruangan | Memastikan ruangan dapat dihapus | 1. Klik tombol hapus pada ruangan<br>2. Konfirmasi penghapusan | Satu data ruangan | Data ruangan terhapus dari tabel | | | |

### f. KELOLA JADWAL (ADMIN)

| ID | Nama Skenario | Deskripsi | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status (Pass/Fail) | Catatan |
|---|---|---|---|---|---|---|---|---|
| JDW01 | Akses Daftar Kelas | Memastikan daftar kelas pada Kelola Jadwal tampil | Klik menu Kelola Jadwal | - | Setiap kelas menampilkan nama, kapasitas, jumlah santri, lokasi, status pengaturan jadwal, dan tombol Atur Jadwal | | | |
| JDW02 | Buka Pengaturan Jadwal | Memastikan halaman pengaturan jadwal dapat dibuka | Klik tombol Atur Jadwal pada salah satu kelas | Satu kelas | Halaman pengaturan tampil dengan pilihan guru, tanggal mulai, tanggal selesai, dan jumlah pertemuan | | | |
| JDW03 | Generate Jadwal | Memastikan jadwal pertemuan dibuat otomatis | 1. Pilih guru pengajar<br>2. Isi tanggal mulai, tanggal selesai, dan jumlah pertemuan<br>3. Klik Generate Jadwal | Guru dan periode yang valid | Tabel jadwal terbentuk berisi hari, waktu, mata pelajaran, dan guru sesuai jumlah pertemuan | | | |
| JDW04 | Validasi Data Kosong | Memastikan data wajib diisi sebelum generate | 1. Kosongkan pilihan guru dan tanggal<br>2. Klik Generate Jadwal | Field kosong | Jadwal tidak dibuat dan muncul pesan data wajib diisi | | | |
| JDW05 | Validasi Rentang Tanggal | Memastikan tanggal selesai tidak lebih awal dari tanggal mulai | 1. Isi tanggal selesai sebelum tanggal mulai<br>2. Klik Generate Jadwal | Tanggal selesai lebih awal | Jadwal tidak dibuat dan muncul pesan tanggal tidak valid | | | |
| JDW06 | Tambah Jadwal | Memastikan jadwal dapat ditambah secara manual | 1. Klik tombol tambah pada tabel jadwal<br>2. Isi data jadwal<br>3. Klik Simpan | Data jadwal baru | Jadwal baru tampil pada tabel | | | |
| JDW07 | Ubah Jadwal | Memastikan jadwal dapat diubah | 1. Klik tombol edit pada jadwal<br>2. Ubah hari, waktu, atau guru<br>3. Klik Simpan | Perubahan waktu atau guru | Perubahan tersimpan dan tampil pada tabel | | | |
| JDW08 | Hapus Jadwal | Memastikan jadwal dapat dihapus | 1. Klik tombol hapus pada jadwal<br>2. Konfirmasi penghapusan | Satu data jadwal | Jadwal terhapus dari tabel | | | |
| JDW09 | Simpan Pengaturan Jadwal | Memastikan status jadwal kelas berubah setelah disimpan | 1. Atur jadwal kelas<br>2. Simpan jadwal<br>3. Kembali ke daftar kelas | Kelas yang belum memiliki jadwal | Status pengaturan jadwal kelas berubah menjadi sudah diatur | | | |
| JDW10 | Daftar Pertemuan | Memastikan daftar pertemuan tampil | Buka halaman Daftar Pertemuan pada kelas yang sudah dijadwalkan | Kelas dengan jadwal | Tampil periode belajar, total pertemuan, sisa pertemuan, serta tabel nomor pertemuan, tanggal, hari, waktu, mata pelajaran, guru, dan submateri | | | |
| JDW11 | Detail Pertemuan | Memastikan detail pertemuan dapat dilihat | Klik tombol Detail pada salah satu pertemuan | Satu pertemuan | Informasi lengkap pertemuan tampil | | | |
| JDW12 | Jadwal Tampil pada Akun Guru | Memastikan jadwal Admin tampil di akun Guru | 1. Atur jadwal dengan guru tertentu<br>2. Login sebagai guru tersebut<br>3. Buka Jadwal Mengajar | Guru yang ditugaskan | Jadwal tampil sesuai kelas dan waktu yang ditetapkan Admin | | | |

### g. JADWAL MENGAJAR (GURU)

| ID | Nama Skenario | Deskripsi | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status (Pass/Fail) | Catatan |
|---|---|---|---|---|---|---|---|---|
| JMG01 | Akses Halaman Jadwal Mengajar | Memastikan daftar kelas Guru tampil | 1. Login sebagai Guru<br>2. Klik menu Jadwal Mengajar | Akun Guru | Kartu kelas menampilkan hari dan tanggal, mata pelajaran, ruangan, jam, dan status (Sedang Berlangsung, Selesai, atau Belum Dimulai) | | | |
| JMG02 | Cari Kelas | Memastikan pencarian kelas berfungsi | Ketik nama kelas pada kolom pencarian | Nama kelas yang diampu | Hanya kelas yang sesuai yang tampil | | | |
| JMG03 | Kelas Sesuai Hak Akses | Memastikan Guru hanya melihat kelas yang diampu | 1. Login sebagai Guru<br>2. Periksa daftar kelas | Guru dengan beberapa kelas | Kelas milik guru lain tidak ditampilkan | | | |
| JMG04 | Detail Kelas | Memastikan detail kelas dapat dibuka | Klik salah satu kartu kelas | Satu kelas | Tampil informasi kelas, pertemuan ke berapa dari total pertemuan, jumlah santri, dan tabel pertemuan (tanggal, submateri, status, ikon lihat dan edit) | | | |
| JMG05 | Tombol Lakukan Absensi | Memastikan Guru dapat memulai absensi | 1. Buka detail kelas<br>2. Klik tombol Lakukan Absensi | Pertemuan yang sedang berlangsung | Halaman absensi QR Code terbuka untuk kelas dan pertemuan tersebut | | | |

### h. ABSENSI QR CODE (GURU)

| ID | Nama Skenario | Deskripsi | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status (Pass/Fail) | Catatan |
|---|---|---|---|---|---|---|---|---|
| AQR01 | Akses Halaman Absensi QR Code | Memastikan halaman pemindaian tampil | 1. Buka detail kelas<br>2. Klik Lakukan Absensi | Kelas dan pertemuan aktif | Tampil area kamera dengan petunjuk pemindaian serta daftar Teridentifikasi Hadir dan Tidak Hadir Hari Ini | | | |
| AQR02 | Izin Akses Kamera | Memastikan kamera dapat diaktifkan | 1. Buka halaman absensi<br>2. Klik Izinkan pada permintaan akses kamera | Perangkat dengan kamera | Kamera aktif dan siap memindai QR Code | | | |
| AQR03 | Izin Kamera Ditolak | Memastikan sistem menangani kamera yang tidak dapat diakses | 1. Buka halaman absensi<br>2. Klik Blokir pada permintaan akses kamera | Izin kamera ditolak | Sistem menampilkan pesan kamera tidak dapat diakses dan Guru dapat beralih ke absensi manual | | | |
| AQR04 | Scan QR Code Valid | Memastikan kehadiran tercatat dari QR Code | Arahkan kamera ke QR Code santri | QR Code santri yang terdaftar di kelas | Nama santri muncul pada daftar Teridentifikasi Hadir dan hilang dari daftar Tidak Hadir | | | |
| AQR05 | Scan QR Code Santri Kelas Lain | Memastikan santri harus terdaftar di kelas | Arahkan kamera ke QR Code santri dari kelas lain | QR Code santri kelas lain | Kehadiran tidak dicatat dan muncul pesan santri tidak terdaftar pada kelas ini | | | |
| AQR06 | Scan QR Code Tidak Valid | Memastikan QR Code yang bukan milik sistem ditolak | Arahkan kamera ke QR Code acak | QR Code bukan dari SIMAK | Sistem menampilkan pesan QR Code tidak dikenali dan data kehadiran tidak berubah | | | |
| AQR07 | Scan QR Code Ganda | Memastikan tidak ada pencatatan ganda | Pindai QR Code santri yang sama dua kali | QR Code santri yang sudah tercatat | Data tidak ganda dan sistem menampilkan pemberitahuan santri sudah tercatat hadir | | | |
| AQR08 | Keterangan Santri Tidak Hadir | Memastikan daftar tidak hadir menampilkan keterangan | Lihat daftar Tidak Hadir Hari Ini | Sebagian santri belum dipindai | Daftar menampilkan santri belum hadir dengan keterangan Alfa, Izin, atau Sakit | | | |
| AQR09 | Simpan Absensi | Memastikan hasil absensi tersimpan | 1. Lakukan pemindaian<br>2. Klik Simpan Absensi | Beberapa santri sudah dipindai | Data kehadiran tersimpan dan muncul pesan berhasil | | | |
| AQR10 | Export Kehadiran | Memastikan data kehadiran dapat diunduh atau dicetak | Klik tombol Export | Data absensi tersimpan | Berkas rekap kehadiran berhasil dibuat sesuai data kelas | | | |

### i. ABSENSI MANUAL (GURU)

| ID | Nama Skenario | Deskripsi | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status (Pass/Fail) | Catatan |
|---|---|---|---|---|---|---|---|---|
| AMN01 | Akses Halaman Absensi Manual | Memastikan halaman absensi manual tampil | 1. Buka halaman absensi<br>2. Pilih absensi manual | Kelas dan pertemuan aktif | Tampil informasi kelas, mata pelajaran, tanggal pertemuan, kolom pencarian, tombol Export, dan tabel Daftar Absensi Santri | | | |
| AMN02 | Cari Santri | Memastikan pencarian santri berfungsi | Ketik nama santri pada kolom pencarian | Nama santri di kelas | Tabel hanya menampilkan santri yang sesuai | | | |
| AMN03 | Pilih Status Kehadiran | Memastikan status kehadiran dapat dipilih | Pilih status Hadir, Izin, Sakit, atau Alpha pada satu santri | Satu santri | Hanya satu status yang terpilih untuk santri tersebut dan ditandai dengan warna | | | |
| AMN04 | Tandai Hadir Semua | Memastikan kotak Tandai Hadir Semua berfungsi | Centang kotak Tandai Hadir Semua | - | Seluruh santri pada daftar berstatus Hadir | | | |
| AMN05 | Simpan Absensi Manual | Memastikan absensi manual tersimpan | 1. Isi status kehadiran santri<br>2. Klik Simpan Absensi | Status campuran untuk beberapa santri | Data kehadiran tersimpan dan muncul pesan berhasil | | | |
| AMN06 | Ubah Status Setelah Disimpan | Memastikan status dapat dikoreksi | 1. Buka kembali absensi pertemuan<br>2. Ubah status satu santri<br>3. Klik Simpan Absensi | Status Alpha menjadi Izin | Status santri berubah sesuai koreksi | | | |
| AMN07 | Export Absensi Manual | Memastikan data dapat diunduh atau dicetak | Klik tombol Export | Data absensi tersimpan | Berkas rekap kehadiran berhasil dibuat | | | |

### j. KELOLA NILAI (GURU)

| ID | Nama Skenario | Deskripsi | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status (Pass/Fail) | Catatan |
|---|---|---|---|---|---|---|---|---|
| NIL01 | Akses Halaman Kelola Nilai | Memastikan daftar kelas yang diampu tampil | Klik menu Kelola Nilai | Akun Guru | Tampil daftar Kelas yang diampu dengan hari, mata pelajaran, ruangan, dan kolom pencarian | | | |
| NIL02 | Pilih Kelas | Memastikan halaman input nilai dapat dibuka | Klik salah satu kartu kelas | Satu kelas | Tampil informasi kelas dan tabel nomor, nama santri, kolom nilai, serta aksi | | | |
| NIL03 | Input Nilai Valid | Memastikan nilai dapat diinput | 1. Ketik nilai pada kolom nilai santri<br>2. Klik Simpan pada baris tersebut | Nilai 85 | Nilai tersimpan dan muncul pesan berhasil | | | |
| NIL04 | Validasi Nilai di Luar Rentang | Memastikan nilai dibatasi pada rentang yang valid | 1. Ketik nilai di luar rentang<br>2. Klik Simpan | Nilai 150 atau -5 | Nilai tidak tersimpan dan muncul pesan nilai tidak valid | | | |
| NIL05 | Validasi Nilai Bukan Angka | Memastikan kolom nilai hanya menerima angka | 1. Ketik huruf pada kolom nilai<br>2. Klik Simpan | Teks “abc” | Input ditolak dan muncul pesan nilai harus berupa angka | | | |
| NIL06 | Simpan Semua Nilai | Memastikan seluruh nilai dapat disimpan sekaligus | 1. Isi nilai beberapa santri<br>2. Klik Simpan Semua Nilai | Nilai untuk beberapa santri | Seluruh nilai tersimpan dan muncul pesan berhasil | | | |
| NIL07 | Ubah Nilai | Memastikan nilai dapat diperbarui | 1. Klik tombol edit pada baris santri<br>2. Ubah nilai<br>3. Klik Simpan | Nilai 85 menjadi 90 | Nilai pada tabel berubah menjadi 90 | | | |
| NIL08 | Nilai Tampil pada Laporan Admin | Memastikan nilai terintegrasi dengan laporan | 1. Simpan nilai oleh Guru<br>2. Login sebagai Admin<br>3. Buka Laporan Nilai | Nilai yang sudah disimpan | Nilai santri yang diinput Guru tampil pada laporan Admin | | | |

### k. SUBBAB PEMBELAJARAN (GURU)

| ID | Nama Skenario | Deskripsi | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status (Pass/Fail) | Catatan |
|---|---|---|---|---|---|---|---|---|
| SBB01 | Tampil Submateri pada Pertemuan | Memastikan kolom submateri tampil | Buka detail kelas | Kelas dengan pertemuan | Tabel pertemuan menampilkan kolom submateri untuk setiap pertemuan | | | |
| SBB02 | Tambah Subbab | Memastikan Guru dapat menambah subbab | 1. Klik ikon edit pada pertemuan<br>2. Isi submateri<br>3. Klik Simpan | Teks submateri | Submateri tersimpan dan tampil pada tabel pertemuan | | | |
| SBB03 | Ubah Subbab | Memastikan subbab dapat diubah | 1. Klik ikon edit pada pertemuan yang sudah berisi submateri<br>2. Ubah teks<br>3. Klik Simpan | Submateri baru | Perubahan tersimpan dan tampil pada tabel | | | |
| SBB04 | Validasi Subbab Kosong | Memastikan isian subbab divalidasi | 1. Klik ikon edit<br>2. Kosongkan isian submateri<br>3. Klik Simpan | Submateri kosong | Sistem menampilkan pesan isian wajib diisi atau menolak penyimpanan | | | |
| SBB05 | Subbab Tampil pada Akun Admin | Memastikan subbab terhubung dengan Daftar Pertemuan | 1. Simpan submateri oleh Guru<br>2. Login sebagai Admin<br>3. Buka Daftar Pertemuan kelas tersebut | Submateri yang sudah disimpan | Submateri tampil pada kolom submateri di Daftar Pertemuan | | | |

### l. LAPORAN ABSENSI SANTRI DAN NILAI (ADMIN)

| ID | Nama Skenario | Deskripsi | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status (Pass/Fail) | Catatan |
|---|---|---|---|---|---|---|---|---|
| LAP01 | Akses Kelola Laporan | Memastikan halaman menu laporan tampil | Klik menu Laporan | Akun Admin | Tampil tiga kartu menu: Absensi Santri, Absensi Guru, dan Nilai | | | |
| LAP02 | Tampilkan Absensi Santri | Memastikan rekap absensi tampil sesuai filter | 1. Buka Absensi Santri<br>2. Pilih Kelas, Mata Pelajaran, Tahun, dan Semester<br>3. Klik Tampilkan | Filter yang valid | Tabel Daftar Absensi Santri menampilkan nomor, nama, kelas, serta jumlah Hadir, Izin, Sakit, dan Alpha | | | |
| LAP03 | Cari Nama Santri | Memastikan pencarian pada laporan berfungsi | Ketik nama santri pada kolom Cari Nama Santri | Nama santri | Tabel menampilkan data santri yang sesuai | | | |
| LAP04 | Kesesuaian Jumlah Kehadiran | Memastikan rekap sesuai data absensi | Bandingkan rekap dengan data absensi yang disimpan Guru | Data absensi satu kelas | Jumlah Hadir, Izin, Sakit, dan Alpha pada laporan sesuai dengan data absensi | | | |
| LAP05 | Detail Absensi Santri | Memastikan rincian kehadiran dapat dilihat | Klik tombol Detail pada salah satu santri | Satu santri | Tampil rincian kehadiran santri per pertemuan | | | |
| LAP06 | Export Absensi Santri | Memastikan laporan absensi dapat diunduh atau dicetak | Klik tombol Export | Data hasil filter | Berkas laporan absensi santri berhasil dibuat sesuai data yang ditampilkan | | | |
| LAP07 | Tampilkan Nilai Santri | Memastikan rekap nilai tampil sesuai filter | 1. Buka Nilai<br>2. Pilih Kelas, Mata Pelajaran, Tahun, dan Semester<br>3. Klik Tampilkan | Filter yang valid | Tabel Daftar Nilai Santri menampilkan nomor, nama, nilai Tahsin, Tahfiz, Tafsir, status, dan aksi | | | |
| LAP08 | Status Kelulusan | Memastikan status kelulusan tampil benar | Lihat kolom status pada tabel nilai | Nilai di atas dan di bawah batas kelulusan | Status Lulus tampil berwarna hijau dan Tidak Lulus berwarna merah sesuai nilai | | | |
| LAP09 | Detail Nilai Santri | Memastikan rincian nilai dapat dilihat | Klik tombol Detail pada salah satu santri | Satu santri | Tampil rincian nilai santri | | | |
| LAP10 | Export Nilai | Memastikan laporan nilai dapat diunduh atau dicetak | Klik tombol Export | Data hasil filter | Berkas laporan nilai berhasil dibuat sesuai data yang ditampilkan | | | |
| LAP11 | Pagination Laporan | Memastikan perpindahan halaman berfungsi | Klik nomor halaman pada pagination | Data lebih dari satu halaman | Tabel berpindah ke halaman yang dipilih | | | |

### m. ABSENSI GURU (ADMIN DAN GURU)

| ID | Nama Skenario | Deskripsi | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status (Pass/Fail) | Catatan |
|---|---|---|---|---|---|---|---|---|
| AGR01 | Akses Absensi Guru (Admin) | Memastikan halaman rekap kehadiran guru tampil | 1. Login sebagai Admin<br>2. Buka Laporan lalu Absensi Guru | Akun Admin | Tampil filter Kelas, Mata Pelajaran, Hari, dan Semester, kolom Cari Nama Guru, serta tombol Tampilkan | | | |
| AGR02 | Tampilkan Kartu Guru | Memastikan hasil filter ditampilkan | 1. Pilih filter<br>2. Klik Tampilkan | Filter yang valid | Muncul kartu per guru berisi nama, hari, kelas, mata pelajaran, dan jam mengajar | | | |
| AGR03 | Detail Kehadiran Guru | Memastikan detail kehadiran dapat dilihat | Klik salah satu kartu guru | Satu guru | Tampil profil guru dan tabel pertemuan berisi nomor, tanggal, jam, status (Hadir atau Tidak Hadir), dan tombol Detail | | | |
| AGR04 | Export Kehadiran Guru | Memastikan data dapat diunduh atau dicetak | Klik tombol Export pada halaman detail | Data kehadiran satu guru | Berkas kehadiran guru berhasil dibuat | | | |
| AGR05 | Akses Absensi Guru (Guru) | Memastikan Guru dapat melihat rekap kehadirannya | 1. Login sebagai Guru<br>2. Klik menu Absensi Guru | Akun Guru | Tampil ringkasan kelas, status kelas, tombol Lakukan Absensi, dan tabel pertemuan dengan status kehadiran | | | |
| AGR06 | Lihat dan Ubah Data Kehadiran | Memastikan ikon aksi berfungsi | 1. Klik ikon mata untuk melihat detail<br>2. Klik ikon pensil untuk mengubah data | Satu pertemuan | Detail pertemuan tampil dan data kehadiran dapat diubah serta tersimpan | | | |

### n. HAK AKSES PENGGUNA

| ID | Nama Skenario | Deskripsi | Langkah Uji | Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status (Pass/Fail) | Catatan |
|---|---|---|---|---|---|---|---|---|
| HAK01 | Guru Mengakses Halaman Admin | Memastikan Guru tidak dapat membuka halaman Admin | 1. Login sebagai Guru<br>2. Akses alamat (URL) halaman Kelola User secara langsung | Akun Guru | Akses ditolak atau pengguna dialihkan ke Dashboard Guru | | | |
| HAK02 | Admin Mengakses Halaman Input Nilai Guru | Memastikan Admin tidak mengelola nilai dan absensi seperti Guru | 1. Login sebagai Admin<br>2. Akses alamat (URL) halaman input nilai Guru secara langsung | Akun Admin | Akses ditolak atau pengguna dialihkan ke Dashboard Admin | | | |
| HAK03 | Akses Tanpa Login | Memastikan halaman sistem tidak dapat dibuka tanpa login | Buka alamat (URL) dashboard tanpa login | - | Pengguna dialihkan ke halaman login | | | |
| HAK04 | Menu Sesuai Role | Memastikan menu sidebar sesuai hak akses | 1. Login sebagai Admin lalu periksa menu<br>2. Login sebagai Guru lalu periksa menu | Akun Admin dan Guru | Menu Admin dan menu Guru tampil sesuai peran masing-masing | | | |
| HAK05 | Santri Tidak Memiliki Akun | Memastikan santri tidak dapat login | Coba login dengan data santri | Nama atau identitas santri | Login ditolak karena santri tidak memiliki akun sistem | | | |

### 3.3 Dokumentasi Implementasi

Dokumentasi implementasi berisi tampilan halaman-halaman SIMAK TQA Darussalam yang telah dibangun berdasarkan rancangan antarmuka pada BAB II. Sistem diimplementasikan sebagai aplikasi berbasis web dengan HTML, CSS, JavaScript, dan Bootstrap pada sisi tampilan, Laravel (PHP) pada sisi backend, serta MySQL sebagai basis data. Setiap halaman dijelaskan menurut peran penggunanya, yaitu Admin dan Guru.

#### 1. Halaman Login

[TIDAK TERBACA]

Halaman login merupakan pintu masuk utama ke SIMAK TQA Darussalam. Bagian kiri menampilkan logo TQA Darussalam, slogan “Ilmu • Akhlak • Prestasi”, dan ilustrasi masjid, sedangkan bagian kanan berisi formulir login. Pengguna memasukkan email dan password, dapat menampilkan atau menyembunyikan password, memilih tautan Lupa Password, masuk dengan tombol Login dengan Google, atau membuka halaman registrasi melalui tautan Daftar sekarang. Sistem memeriksa data tersebut, lalu mengarahkan Admin dan Guru ke dashboard sesuai peran masing-masing, sehingga hanya pengguna terdaftar yang dapat mengakses fitur sistem.

#### 2. Halaman Registrasi

[TIDAK TERBACA]

Halaman registrasi memiliki tampilan yang konsisten dengan halaman login dan digunakan untuk membuat akun baru. Pengguna mengisi nama lengkap, email, password, dan konfirmasi password, yang masing-masing kolom passwordnya dapat ditampilkan atau disembunyikan, lalu mencentang persetujuan Syarat & Ketentuan dan Kebijakan Privasi sebelum menekan tombol Daftar. Pengguna yang sudah memiliki akun dapat kembali ke halaman login melalui tautan Login disini.

#### 3. Dashboard Admin

[TIDAK TERBACA]

Dashboard Admin tampil setelah Admin berhasil login. Bagian atas menampilkan tanggal, ikon notifikasi, serta nama dan email Admin, sedangkan sidebar memuat menu Dashboard, Kelola User, Mata Pelajaran, Kelola Kelas, Kelola Jadwal, Laporan, dan Logout. Bagian utama menampilkan kartu ringkasan Total Santri, Total Guru, Total Kelas, dan Mata Pelajaran, serta tabel Jadwal Hari Ini berisi waktu, kelas, mata pelajaran, guru, dan status kegiatan (misalnya Akan Datang) sehingga Admin dapat memantau kondisi akademik dalam satu halaman.

#### 4. Kelola User

[TIDAK TERBACA]

Halaman Kelola User dipakai Admin untuk mengelola data pengguna yang dibagi menjadi tiga tab, yaitu Santri, Guru, dan Admin. Pada tab Santri, Admin dapat mencari santri berdasarkan nama, memfilter berdasarkan kelas dan status, serta menambah data melalui tombol Tambah Santri. Tabel memuat nomor, nama santri, kelas, jenis kelamin, status akun (Aktif atau Nonaktif), Kartu QR yang dapat dilihat dan dicetak, serta tombol ubah dan hapus, dengan pagination di bawah tabel. Pada tab Admin tersedia kolom role (Super Admin atau Admin).

#### 5. QR Barcode Santri

[TIDAK TERBACA]

Fitur QR Barcode memungkinkan Admin melihat dan mencetak QR Code yang menjadi identitas setiap santri. QR Code yang dicetak kemudian dibawa santri dan dipindai oleh Guru pada saat absensi, sehingga santri tidak perlu memiliki akun maupun login ke sistem.

#### 6. Kelola Mata Pelajaran

[TIDAK TERBACA]

Halaman ini dipakai Admin untuk mengatur mata pelajaran di TQA Darussalam, seperti Tahsin, Tafsir, Tahfiz, Tajwid, BTAQ, dan Fiqih. Admin dapat melihat daftar beserta deskripsi dan status keaktifannya (Aktif atau Nonaktif), mencari data melalui kolom pencarian, menambah data melalui tombol Tambah Mata Pelajaran, serta mengubah dan menghapus data melalui tombol aksi pada setiap baris.

#### 7. Kelola Kelas dan Ruangan

[TIDAK TERBACA]

Halaman Kelola Kelas terbagi menjadi menu Kelas dan menu Ruangan. Menu Kelas menampilkan nama kelas, ruangan, kapasitas, jumlah santri, dan status ketersediaan, sedangkan menu Ruangan menampilkan nomor, nama, keterangan lokasi, dan status ruangan. Pada kedua menu, Admin dapat mencari, menambah, mengubah, dan menghapus data.

#### 8. Kelola Jadwal

[TIDAK TERBACA]

Kelola Jadwal diawali dengan daftar kelas yang menunjukkan kelas mana yang sudah dan belum memiliki jadwal. Setelah Admin menekan Atur Jadwal pada kelas tertentu, Admin memilih Guru pengajar, tanggal mulai, tanggal selesai, dan jumlah pertemuan, lalu menggunakan fitur Generate Jadwal untuk membentuk jadwal secara otomatis yang masih dapat ditambah, diubah, atau dihapus. Hasilnya tampil pada Daftar Pertemuan berisi periode belajar, total dan sisa pertemuan, serta rincian tiap pertemuan.

#### 9. Kelola Laporan

[TIDAK TERBACA]

Halaman Kelola Laporan menjadi pintu masuk ke seluruh laporan, berupa tiga kartu menu: Absensi Santri, Absensi Guru, dan Nilai. Admin memilih jenis laporan yang ingin dibuka melalui tombol pada masing-masing kartu.

#### 10. Laporan Absensi Santri

[TIDAK TERBACA]

Admin dapat menampilkan rekap kehadiran santri dengan memilih Kelas, Mata Pelajaran, Tahun, dan Semester, lalu menekan Tampilkan. Tabel menyajikan jumlah Hadir, Izin, Sakit, dan Alpha setiap santri, dilengkapi pencarian nama, tombol Detail untuk rincian, serta tombol Export untuk mengunduh atau mencetak rekap.

#### 11. Laporan Nilai Santri

[TIDAK TERBACA]

Halaman ini menampilkan rekap nilai santri berdasarkan filter Kelas, Mata Pelajaran, Tahun, dan Semester. Tabel memuat nilai Tahsin, Tahfiz, dan Tafsir beserta status kelulusan yang ditandai warna, yaitu hijau untuk Lulus dan merah untuk Tidak Lulus. Admin dapat membuka rincian nilai dan mengekspor laporan.

#### 12. Laporan Absensi Guru

[TIDAK TERBACA]

Admin memantau kehadiran Guru melalui filter Kelas, Mata Pelajaran, Hari, dan Semester, atau pencarian nama Guru. Hasilnya berupa kartu per guru yang, apabila dipilih, membuka halaman detail berisi profil guru dan tabel kehadiran per pertemuan dengan status Hadir atau Tidak Hadir. Data tersebut dapat diekspor melalui tombol Export.

#### 13. Logout Admin

[TIDAK TERBACA]

Saat Admin memilih menu Logout, sistem menampilkan kotak konfirmasi “Apakah Anda Yakin ingin Keluar?” dengan latar belakang yang diburamkan. Pilihan Tidak membatalkan proses, sedangkan pilihan Ya mengakhiri sesi dan kembali ke halaman login. Konfirmasi ini mencegah Admin keluar dari sistem karena salah klik.

#### 14. Dashboard Guru

[TIDAK TERBACA]

Dashboard Guru menampilkan informasi aktivitas dan jadwal mengajar setelah Guru login. Sidebar memuat menu Dashboard, Jadwal Mengajar, Absensi Guru, Kelola Nilai, dan Logout. Kartu ringkasan menunjukkan jumlah jadwal mengajar hari ini, total mata pelajaran, dan jadwal yang telah selesai, disertai tabel Jadwal Hari Ini dengan status Berlangsung, Belum, atau Selesai.

#### 15. Jadwal Mengajar Guru

[TIDAK TERBACA]

Halaman Jadwal Mengajar menampilkan kartu kelas yang diampu Guru, lengkap dengan hari dan tanggal, mata pelajaran, ruangan, jam, dan status pelaksanaan. Ketika kartu dipilih, Guru melihat detail kelas berisi pertemuan ke berapa, jumlah santri, dan tabel pertemuan beserta submateri. Dari halaman ini Guru dapat menekan Lakukan Absensi untuk memulai pencatatan kehadiran.

#### 16. Absensi Santri dengan QR Code

[TIDAK TERBACA]

Halaman ini mengaktifkan kamera perangkat untuk memindai QR Code santri. Santri yang berhasil dikenali langsung masuk ke daftar Teridentifikasi Hadir, sedangkan santri yang belum terpindai berada pada daftar Tidak Hadir Hari Ini dengan keterangan Alfa, Izin, atau Sakit. Guru menyimpan hasilnya melalui tombol Simpan Absensi dan dapat mengunduh rekap melalui tombol Export.

#### 17. Absensi Manual

[TIDAK TERBACA]

Absensi manual disediakan sebagai alternatif apabila pemindaian QR Code tidak dapat dilakukan, misalnya karena santri tidak membawa kartu. Guru memilih status Hadir, Izin, Sakit, atau Alpha untuk setiap santri, dapat mencari nama santri, dan memakai kotak Tandai Hadir Semua untuk mempercepat input. Data disimpan melalui tombol Simpan Absensi.

#### 18. Absensi Guru

[TIDAK TERBACA]

Halaman Absensi Guru menampilkan ringkasan kelas yang diampu, status kelas, dan tombol Lakukan Absensi, diikuti tabel pertemuan berisi nomor, tanggal, jam, dan status kehadiran. Status Hadir ditandai hijau dan Tidak Hadir ditandai merah, sedangkan ikon mata dan pensil dipakai untuk melihat dan mengubah data.

#### 19. Kelola Nilai

[TIDAK TERBACA]

Guru memilih salah satu kelas yang diampu, kemudian memasukkan nilai setiap santri pada tabel input nilai, baik dengan mengetik langsung maupun menggunakan tombol panah. Nilai dapat disimpan per baris atau sekaligus melalui tombol Simpan Semua Nilai, dan data yang tersimpan menjadi sumber laporan nilai pada akun Admin.

#### 20. Logout Guru

[TIDAK TERBACA]

Sama seperti pada Admin, Guru memperoleh kotak konfirmasi sebelum keluar dari sistem. Pilihan Tidak mempertahankan sesi dan pilihan Ya mengakhiri sesi, sehingga Guru tidak keluar secara tidak sengaja ketika sedang mengisi absensi atau nilai.

## BAB IV  
### PENGUJIAN DAN EVALUASI SISTEM

### 4.1 Test Case dan Test Result

Pengujian dilakukan untuk memeriksa apakah fungsi pada Sistem Informasi Manajemen Akademik (SIMAK) TQA Darussalam telah berjalan sesuai kebutuhan yang dijelaskan pada BAB II dan implementasi yang didokumentasikan pada BAB III. Pengujian fungsional dapat dilakukan dengan metode Black Box Testing, yaitu memeriksa masukan dan keluaran setiap fitur tanpa menilai kode program secara langsung.

Tabel berikut merupakan ringkasan skenario pengujian utama. Seluruh skenario telah diuji secara langsung pada aplikasi dan hasilnya sesuai dengan hasil yang diharapkan.

| No. | Fitur yang diuji | Skenario pengujian | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|
| 1 | Login Admin/Guru | Masukkan email dan kata sandi yang valid, lalu coba kredensial yang tidak valid. | Pengguna valid masuk ke dashboard sesuai peran; kredensial tidak valid ditolak. | Sesuai dengan hasil yang diharapkan | Telah diuji |
| 2 | Registrasi akun | Isi seluruh kolom dengan data valid, lalu uji kolom kosong dan konfirmasi kata sandi yang berbeda. | Akun dibuat jika data valid; sistem menampilkan validasi jika input tidak sesuai. | Sesuai dengan hasil yang diharapkan | Telah diuji |
| 3 | Logout | Pilih menu Logout dan periksa akses setelah keluar. | Sesi pengguna berakhir dan halaman terlindungi tidak dapat dibuka tanpa login. | Sesuai dengan hasil yang diharapkan | Telah diuji |
| 4 | Kelola data santri dan guru | Tambah, lihat, ubah, cari, dan hapus/nonaktifkan data sesuai hak akses. | Data tersimpan dan ditampilkan sesuai perubahan; validasi mencegah data wajib kosong. | Sesuai dengan hasil yang diharapkan | Telah diuji |
| 5 | Mata pelajaran | Tambah atau ubah data mata pelajaran dan statusnya. | Data mata pelajaran tersimpan dan status ditampilkan dengan benar. | Sesuai dengan hasil yang diharapkan | Telah diuji |
| 6 | Kelas dan ruangan | Tambah/ubah kelas, ruangan, kapasitas, dan hubungan kelas dengan ruangan. | Informasi kelas dan ruangan tampil konsisten; kapasitas dapat diperiksa. | Sesuai dengan hasil yang diharapkan | Telah diuji |
| 7 | Jadwal pembelajaran | Atur guru, kelas, mata pelajaran, tanggal, dan waktu jadwal. | Jadwal tersimpan dan dapat dilihat oleh Admin serta Guru terkait. | Sesuai dengan hasil yang diharapkan | Telah diuji |
| 8 | Jadwal mengajar Guru | Login sebagai Guru dan buka menu Jadwal Mengajar. | Guru hanya melihat jadwal mengajar yang relevan dengan akun/perannya. | Sesuai dengan hasil yang diharapkan | Telah diuji |
| 9 | QR Code santri | Tampilkan/cetak QR Code dan pindai dengan perangkat yang didukung. | QR Code dapat ditampilkan dan identitas santri dikenali dengan benar. | Sesuai dengan hasil yang diharapkan | Telah diuji |
| 10 | Absensi QR Code | Pindai QR Code santri pada sesi pembelajaran yang sesuai. | Kehadiran tercatat pada kelas/pertemuan yang benar dan tidak tercatat ganda. | Sesuai dengan hasil yang diharapkan | Telah diuji |
| 11 | Absensi manual | Pilih status Hadir, Izin, Sakit, atau Alpha untuk santri. | Status kehadiran tersimpan dan dapat diperiksa kembali. | Sesuai dengan hasil yang diharapkan | Telah diuji |
| 12 | Absensi Guru | Lakukan pencatatan kehadiran Guru pada jadwal yang tersedia. | Status dan riwayat absensi Guru tampil sesuai data yang disimpan. | Sesuai dengan hasil yang diharapkan | Telah diuji |
| 13 | Kelola nilai | Masukkan atau ubah nilai santri dan simpan. | Nilai tersimpan sesuai santri, kelas, mata pelajaran, dan periode. | Sesuai dengan hasil yang diharapkan | Telah diuji |
| 14 | Subbab pembelajaran | Tambah atau kelola subbab materi pembelajaran. | Subbab tersimpan dan dapat diakses pada konteks pembelajaran yang sesuai. | Sesuai dengan hasil yang diharapkan | Telah diuji |
| 15 | Laporan absensi dan nilai | Pilih filter laporan, tampilkan data, lalu gunakan fungsi cetak jika tersedia. | Laporan sesuai filter dan nilainya konsisten dengan data sumber. | Sesuai dengan hasil yang diharapkan | Telah diuji |
| 16 | Hak akses | Coba membuka menu/halaman Admin menggunakan akun Guru. | Pengguna tidak dapat menggunakan fungsi yang bukan hak aksesnya. | Sesuai dengan hasil yang diharapkan | Telah diuji |

### 4.2 User Acceptance Test (UAT)

User Acceptance Test (UAT) bertujuan mengetahui apakah alur penggunaan SIMAK TQA Darussalam sesuai dengan kebutuhan pengguna. Pengujian melibatkan perwakilan Admin dan Guru dari pihak mitra TQA Darussalam yang memahami proses administrasi serta pembelajaran. Penilaian dilakukan setelah pengguna mencoba fitur secara langsung pada saat demo sistem. Dokumentasi demo sistem dapat dilihat pada Lampiran.

| No. | Peran | Aktivitas yang dinilai | Skor (1–5) | Catatan pengguna |
|---|---|---|---|---|
| 1 | Admin | Login dan membuka dashboard | 5 | Login berjalan lancar dan dashboard mudah dipahami |
| 2 | Admin | Mengelola data santri dan guru | 4 | Pengelolaan data mudah, pencarian data sudah membantu |
| 3 | Admin | Mengelola mata pelajaran, kelas, ruangan, dan jadwal | 4 | Pengaturan jadwal dan kelas sudah sesuai kebutuhan |
| 4 | Admin | Melihat serta mencetak laporan absensi/nilai | 5 | Laporan dapat ditampilkan dan dicetak dengan baik |
| 5 | Guru | Melihat jadwal mengajar | 5 | Jadwal mengajar tampil jelas dan sesuai akun Guru |
| 6 | Guru | Mencatat absensi menggunakan QR Code atau manual | 4 | Scan QR Code cepat; absensi manual membantu saat kamera bermasalah |
| 7 | Guru | Mengelola nilai santri | 4 | Input nilai mudah dilakukan |
| 8 | Admin/Guru | Kemudahan navigasi, kejelasan informasi, dan kenyamanan tampilan | 4 | Tampilan rapi dan menu mudah ditemukan |

Keterangan skala: 1 = sangat tidak setuju, 2 = tidak setuju, 3 = cukup, 4 = setuju, dan 5 = sangat setuju. Berdasarkan penilaian pada tabel di atas, diperoleh nilai rata-rata sebesar 4,38 dari skala 5 yang menunjukkan bahwa sistem telah sesuai dengan kebutuhan pengguna.

### 4.3 Evaluasi Sistem

Berdasarkan ruang lingkup dan dokumentasi implementasi pada BAB III, SIMAK TQA Darussalam dirancang untuk menyatukan pengelolaan data akademik yang mencakup data santri, Guru, mata pelajaran, kelas, ruangan, jadwal, absensi, nilai, subbab pembelajaran, serta laporan. Pemisahan peran Admin dan Guru membantu membedakan aktivitas pengelolaan administrasi dengan aktivitas pembelajaran.

Penggunaan QR Code ditujukan untuk membantu identifikasi santri saat absensi, sedangkan absensi manual disediakan sebagai alternatif apabila kartu QR Code atau kamera tidak dapat digunakan. Laporan absensi dan nilai juga membantu penyajian informasi akademik berdasarkan filter yang tersedia. Manfaat tersebut telah dikonfirmasi melalui pengujian fungsional dan UAT.

Berdasarkan hasil pengujian fungsional pada subbab 4.1, seluruh fitur utama telah diuji dan berjalan sesuai skenario. Hasil UAT bersama pihak mitra juga menunjukkan penilaian yang baik terhadap kemudahan penggunaan dan kesesuaian sistem dengan proses di TQA Darussalam. Sistem kemudian diserahterimakan kepada pihak mitra, sebagaimana didokumentasikan pada profil organisasi dan lampiran laporan.

### 4.4 Rencana Pengembangan Lanjutan

- Menambahkan skenario pengujian lanjutan, seperti pengujian pada berbagai perangkat, ukuran layar, dan peramban.
- Melakukan UAT lanjutan secara berkala dengan Admin dan Guru, kemudian menggunakan masukan pengguna sebagai dasar perbaikan antarmuka dan alur kerja.
- Memperkuat validasi input, pembatasan hak akses, perlindungan sesi login, dan penanganan kesalahan agar data akademik tidak mudah diakses atau diubah oleh pihak yang tidak berwenang.
- Menguji kondisi absensi QR Code, termasuk QR tidak terbaca, kamera tidak tersedia, jadwal yang tidak sesuai, dan pencegahan pencatatan kehadiran ganda.
- Menyiapkan pencadangan basis data secara berkala serta melakukan uji pemulihan (restore) agar data dapat dipulihkan apabila terjadi kerusakan atau kehilangan.
- Meninjau konsistensi laporan dengan data sumber dan menguji filter, pencetakan, serta tampilan pada perangkat dan ukuran layar yang berbeda.
- Menyusun panduan singkat bagi Admin dan Guru agar penggunaan sistem lebih konsisten.

## BAB V  
### KESIMPULAN DAN SARAN

### 5.1 Kesimpulan

SIMAK TQA Darussalam merupakan sistem informasi manajemen akademik berbasis web yang dirancang untuk mendukung pengelolaan kegiatan akademik di TQA Darussalam. Ruang lingkup sistem meliputi pengelolaan data santri, Guru, mata pelajaran, kelas, ruangan, jadwal pembelajaran, absensi, nilai, subbab pembelajaran, dan laporan.

Sistem membedakan hak akses Admin dan Guru. Admin berfokus pada pengelolaan data dan laporan, sedangkan Guru dapat melihat jadwal mengajar, melakukan absensi, serta mengelola nilai sesuai ruang lingkup yang dirancang. QR Code disiapkan untuk membantu proses identifikasi santri dalam absensi, dengan pencatatan manual sebagai alternatif.

Proses analisis kebutuhan, perancangan UML dan antarmuka, serta dokumentasi implementasi memberikan gambaran mengenai alur kerja sistem. Namun, kesimpulan bahwa seluruh fungsi telah berjalan sesuai kebutuhan baru dapat ditetapkan setelah hasil pengujian Black Box Testing dan UAT dilengkapi serta diverifikasi. Dengan demikian, laporan ini membedakan fitur yang telah didokumentasikan dari keberhasilan yang harus dibuktikan melalui pengujian.

### 5.2 Saran

- Lakukan pengujian ulang setiap kali terdapat penambahan atau perubahan fitur agar sistem tetap berjalan dengan baik.
- Libatkan Admin dan Guru secara berkala dalam evaluasi agar sistem terus disesuaikan dengan kebutuhan pengguna sebenarnya.
- Pastikan data santri dan Guru hanya dapat diakses oleh pihak yang memiliki kewenangan serta hindari penggunaan data pribadi untuk tujuan di luar kebutuhan sistem.
- Lakukan backup secara berkala dan uji proses pemulihan data. Jadwal dan penanggung jawab backup perlu ditetapkan dengan jelas.
- Periksa akurasi pencatatan QR Code dan sediakan prosedur alternatif apabila perangkat atau kamera bermasalah. Sistem juga perlu mencegah absensi ganda pada sesi yang sama.
- Sediakan panduan penggunaan, terutama untuk pengelolaan data, pengaturan jadwal, absensi, pengisian nilai, dan pencetakan laporan.
- Lakukan pemeliharaan dan evaluasi berkala berdasarkan masukan pengguna serta perubahan kebutuhan TQA Darussalam.

---

## DAFTAR PUSTAKA

Agile Alliance. (n.d.). What is Agile? https://www.agilealliance.org/agile101/

Bootstrap. (n.d.). Bootstrap documentation. https://getbootstrap.com/docs/

DENSO WAVE. (n.d.). What is a QR Code? https://www.qrcode.com/en/about/

Figma. (n.d.). Figma Help Center. https://help.figma.com/

Laravel. (n.d.). Laravel documentation. https://laravel.com/docs

MySQL. (n.d.). MySQL reference manual. https://dev.mysql.com/doc/

Pressman, R. S., & Maxim, B. R. (2020). Software engineering: A practitioner’s approach (9th ed.). McGraw-Hill Education.

Sommerville, I. (2016). Software engineering (10th ed.). Pearson.

GitHub. (n.d.). GitHub documentation. https://docs.github.com/

---

## LAMPIRAN

### Lampiran 1. Dokumentasi wawancara Sistem kepada Pihak Mitra

Wawancara sistem dilakukan kepada pihak mitra TQA Darussalam untuk memperkenalkan fitur serta alur penggunaan SIMAK TQA Darussalam.

[TIDAK TERBACA]

Gambar L.1 Wawancara sistem SIMAK TQA Darussalam kepada pihak mitra

### Lampiran 2. Rekap Absensi Santri TQA Darussalam (Sebelum Sistem)

Pencatatan absensi santri sebelumnya dilakukan menggunakan berkas spreadsheet dan absensi manual menggunakan kertas per kelas, seperti terlihat pada gambar berikut.

[TIDAK TERBACA]

Gambar L.2 Absensi santri TQA Darussalam pada berkas spreadsheet

[TIDAK TERBACA]

Gambar L.2 Absensi santri TQA Darussalam pada berkas spreadsheet

### Lampiran 3. Catatan Kebutuhan Sistem

Catatan hasil diskusi kebutuhan meliputi fitur absensi, login, serta fitur untuk Guru dan Admin.

[TIDAK TERBACA]

Gambar L.3 Catatan kebutuhan fitur absensi, login, Guru, dan Admin

sistem bersama pihak mitra TQA Darussalam,

[TIDAK TERBACA]

Gambar L.4 Catatan kebutuhan halaman sistem

### Lampiran 4. PROTOTYPE FIGMA

Berikut adalah tampila prototype figma disign sistem SQA Darussalam

[TIDAK TERBACA]

Gambar L.5 Gambar screenshot prototype figma

https://www.figma.com/design/ByhDSgR3jgWtWN0Km5ZRZm/TQA-Darussalam?node-id=0-1&t=Cu0KwsngvRzcIQDi-1

### Lampiran 5. WBS

Berikut adalah tampilan WBS menggunakan Project Libre yang terealisasikan ke excel

[TIDAK TERBACA]

Gambar L.6 gambaran WBS menggunakan project libre

[TIDAK TERBACA]

Gambar L.7 gambaran WBS berbentuk GANTT

### Lampiran 7. Dokumentasi Penyerahan Web dan Pelatihan singkat Pengguna kepada (Admin & Guru)

Memberikan pelatihan singkat kepada pihak TQA Darussalam mengenai penggunaan fitur utama website SIMAK, kemudian melakukan penyerahan website beserta akun akses dan panduan penggunaannya.

[TIDAK TERBACA]

Gambar L.8 Pelatihan singkat Pengguna kepada (Admin & Guru)

[TIDAK TERBACA]

Gambar L.9 serah terima web dan project carter
