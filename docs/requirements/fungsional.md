# Kebutuhan Fungsional dan Non-Fungsional SIMAK TQA Darussalam

Diekstrak dari PROJECT_CHARTER.md (BAB II, bagian 2.4 Analisis Kebutuhan Sistem)

---

## Kebutuhan Fungsional (KF)

| ID | Modul | Kebutuhan | Kutipan Asli | Nomor Baris |
|---|---|---|---|---|
| KF-01 | Manajemen Pengguna dan Hak Akses | Sistem harus mampu mengatur akses pengguna berdasarkan peran (Admin dan Guru) dengan hak akses berbeda; Santri tidak memiliki akun dan tidak login | "Sistem harus mampu mengatur akses pengguna berdasarkan peran, yaitu Admin dan Guru. Masing-masing pengguna memiliki hak akses yang berbeda sesuai dengan tanggung jawabnya dalam sistem. Admin memiliki akses untuk mengelola data utama dan laporan, sedangkan Guru memiliki akses untuk mengelola kegiatan pembelajaran, kehadiran, nilai, dan subbab pembelajaran. Santri tidak memiliki akun dan tidak melakukan login ke dalam sistem." | 442-444 |
| KF-02 | Manajemen Data Santri | Sistem harus mampu mengelola data santri (tambah, lihat, ubah, kelola) serta menyediakan pembuatan dan pencetakan QR Code untuk identitas absensi | "Sistem harus mampu mengelola data santri yang digunakan dalam proses akademik. Admin dapat menambah, melihat, mengubah, dan mengelola data santri. Sistem juga harus menyediakan proses pembuatan dan pencetakan QR Code untuk setiap santri yang digunakan sebagai identitas dalam proses pencatatan kehadiran." | 446-448 |
| KF-03 | Manajemen Data Guru | Sistem harus mampu mengelola data guru (tambah, lihat, ubah, kelola) untuk pembagian guru dan penyusunan jadwal | "Sistem harus mampu mengelola data guru yang terlibat dalam kegiatan pembelajaran. Admin dapat menambah, melihat, mengubah, dan mengelola data guru. Data guru digunakan dalam proses pembagian guru dan penyusunan jadwal mengajar." | 450-452 |
| KF-04 | Manajemen Kelas dan Kapasitas | Sistem harus mampu mengelola data kelas dan menentukan/kelola kapasitas setiap kelas untuk pembagian santri | "Sistem harus mampu mengelola data kelas yang digunakan dalam kegiatan pembelajaran. Admin dapat mengatur data kelas serta menentukan dan mengelola kapasitas setiap kelas agar pembagian santri dalam kegiatan pembelajaran dapat dikelola sesuai dengan kebutuhan." | 454-456 |
| KF-05 | Manajemen Jadwal Pembelajaran | Sistem harus mampu mengelola jadwal berdasarkan kelas dan guru; Admin membuat/mengatur jadwal dan pembagian guru; Guru melihat jadwal mengajar | "Sistem harus mampu mengelola jadwal pembelajaran berdasarkan kelas dan guru yang ditugaskan. Admin dapat membuat dan mengatur jadwal serta melakukan pembagian guru pada jadwal pembelajaran. Guru dapat melihat jadwal mengajar yang telah ditentukan melalui sistem." | 458-460 |
| KF-06 | Manajemen Kehadiran Santri | Sistem harus mendukung pencatatan kehadiran via QR Code (scan kamera) dan menyediakan alternatif absensi manual; data kehadiran dapat dilihat dan dicetak | "Sistem harus mampu mendukung proses pencatatan kehadiran santri dengan menggunakan QR Code. Guru dapat memindai QR Code santri menggunakan kamera untuk mencatat kehadiran. Apabila pemindaian QR Code tidak dapat dilakukan, sistem menyediakan alternatif pencatatan kehadiran secara manual. Data kehadiran dapat dilihat dan dicetak sesuai kebutuhan." | 462-464 |
| KF-07 | Manajemen Nilai dan Subbab Pembelajaran | Sistem harus mendukung pengelolaan nilai dan subbab; Guru input/kelola nilai dan buat/kelola subbab; Admin lihat/cetak data nilai untuk laporan | "Sistem harus mampu mendukung pengelolaan nilai dan subbab pembelajaran. Guru dapat menginput dan mengelola nilai santri serta membuat dan mengelola subbab pembelajaran. Admin dapat melihat dan mencetak data nilai santri sebagai bagian dari laporan akademik." | 466-468 |
| KF-08 | Pelaporan dan Pencetakan Data | Sistem harus menyediakan data cetak untuk administrasi akademik; Admin cetak kehadiran dan nilai; Guru cetak kehadiran santri; data dari yang tersimpan di sistem | "Sistem harus mampu menyediakan data yang dapat dicetak untuk mendukung kebutuhan administrasi akademik. Admin dapat mencetak data kehadiran dan nilai, sedangkan Guru dapat mencetak data kehadiran santri. Data yang dicetak berasal dari data yang telah tersimpan di dalam sistem." | 470-472 |

---

## Kebutuhan Non-Fungsional (KNF)

| ID | Modul | Kebutuhan | Kutipan Asli | Nomor Baris |
|---|---|---|---|---|
| KNF-01 | Keamanan (Security) | Sistem harus memiliki mekanisme login dan hak akses berbasis peran; Admin dan Guru hanya akses fitur sesuai hak; data akademik dijaga dari akses tidak berwenang | "Sistem harus memiliki mekanisme login dan hak akses berdasarkan peran pengguna untuk membatasi akses terhadap fungsi sistem. Admin dan Guru hanya dapat mengakses fitur yang sesuai dengan hak akses masing-masing. Data akademik yang tersimpan dalam sistem juga harus dijaga agar tidak dapat diakses oleh pengguna yang tidak memiliki hak akses." | 476-478 |
| KNF-02 | Kinerja (Performance) | Sistem harus menjalankan proses kelola data, absensi, input nilai, cetak data dengan baik mendukung aktivitas Admin dan Guru | "Sistem harus mampu menjalankan proses pengelolaan data, pencatatan kehadiran, penginputan nilai, dan pencetakan data dengan baik sehingga dapat mendukung kegiatan Admin dan Guru dalam menjalankan aktivitas akademik." | 480-482 |
| KNF-03 | Keandalan (Reliability) | Sistem harus menyimpan data input pengguna dengan baik dan reusable; absensi QR Code dan manual menghasilkan data sesuai proses | "Sistem harus mampu menyimpan data yang telah dimasukkan oleh pengguna dengan baik dan dapat digunakan kembali ketika dibutuhkan. Proses pencatatan kehadiran melalui QR Code maupun secara manual harus dapat menghasilkan data kehadiran yang sesuai dengan proses yang dilakukan." | 484-486 |
| KNF-04 | Kegunaan (Usability) | Antarmuka mudah dipahami/digunakan Admin dan Guru; menu dan navigasi sederhana dan jelas untuk kelola data, jadwal, kehadiran, nilai, subbab | "Antarmuka sistem harus dirancang agar mudah dipahami dan digunakan oleh Admin dan Guru. Menu dan navigasi sistem harus disusun secara sederhana dan jelas sehingga pengguna dapat menjalankan fungsi seperti pengelolaan data, jadwal, kehadiran, nilai, dan subbab pembelajaran dengan mudah." | 488-490 |
| KNF-05 | Pemeliharaan (Maintainability) | Sistem dikembangkan dengan struktur memungkinkan pemeliharaan/perbaikan; dokumentasi disediakan untuk membantu pemeliharaan dan pengembangan | "Sistem harus dikembangkan dengan struktur yang memungkinkan dilakukannya pemeliharaan dan perbaikan apabila ditemukan kesalahan atau kebutuhan penyesuaian. Dokumentasi sistem juga perlu disediakan untuk membantu proses pemeliharaan dan pengembangan sistem di kemudian hari." | 492-494 |

---

**Catatan:** 
- Sumber: PROJECT_CHARTER.md, BAB II, Bagian 2.4 (baris 440-495)
- Kebutuhan Fungsional: 8 item (KF-01 s.d. KF-08)
- Kebutuhan Non-Fungsional: 5 item (KNF-01 s.d. KNF-05)