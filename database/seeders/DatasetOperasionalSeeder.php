<?php

namespace Database\Seeders;

use App\Models\AbsensiGuru;
use App\Models\AbsensiSantri;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Pertemuan;
use App\Models\Ruangan;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/**
 * Seeder reset dataset operasional SIMAK TQA.
 *
 * PERINGATAN:
 * - Seeder ini MENGHAPUS seluruh baris pada tabel dataset (termasuk tabel users)
 *   lalu membangun ulang dataset demo. Pastikan backup database sudah dibuat.
 * - Hanya boleh dijalankan pada environment non-production DAN database "simak_tqa".
 *   Kedua pengaman diperiksa sebelum ada data yang dihapus.
 * - Tidak memakai TRUNCATE dan tidak menonaktifkan foreign key.
 * - Tabel framework (migrations, cache, cache_locks, jobs, job_batches,
 *   failed_jobs, sessions, password_reset_tokens, personal_access_tokens)
 *   tidak disentuh.
 * - Aman dijalankan berulang: penghapusan dilakukan lebih dulu, lalu data
 *   ditulis memakai updateOrCreate.
 *
 * Jalankan manual dengan:
 *   php artisan db:seed --class=DatasetOperasionalSeeder
 */
class DatasetOperasionalSeeder extends Seeder
{
    public const PASSWORD = 'TqaDemo2026!';

    /** @var array<string, array{id: int, nama: string}> */
    private array $ruangan = [];

    /** @var array<string, array{id: int, nama: string}> */
    private array $mapel = [];

    /** @var array<string, array{id: int, nama: string}> */
    private array $kelas = [];

    /** @var array<string, array{id: int, nama: string}> */
    private array $guru = [];

    /** @var array<string, array<int, array{id: int, nama: string}>> */
    private array $santri = [];

    /** @var array<int, array{id: int, kelas: string, mapel: string, guru: string, guru_id: int, hari: string}> */
    private array $jadwal = [];

    /** @var array<string, int> Peta "jadwal_id:pertemuan_ke" => pertemuan_id */
    private array $pertemuan = [];

    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException(
                'DatasetOperasionalSeeder tidak boleh dijalankan pada environment production.'
            );
        }

        $database = DB::connection()->getDatabaseName();

        if ($database !== 'simak_tqa') {
            throw new RuntimeException(sprintf(
                'DatasetOperasionalSeeder hanya boleh dijalankan pada database "simak_tqa". Database aktif: "%s".',
                $database ?? '(null)'
            ));
        }

        DB::transaction(function (): void {
            $this->hapusDatasetLama();

            $this->buatAkun();
            $this->buatRuangan();
            $this->buatMataPelajaran();
            $this->buatKelas();
            $this->buatSantri();
            $this->buatJadwal();
            $this->buatPertemuan();
            $this->buatAbsensiGuru();
            $this->buatAbsensiSantri();
            $this->buatNilai();
        });
    }

    // -----------------------------------------------------------------
    // 1. Penghapusan terkontrol (child -> parent)
    // -----------------------------------------------------------------

    /**
     * Urutan mengikuti foreign key pada migration:
     * nilais          -> santris, jadwals
     * absensi_santris -> pertemuans, santris
     * absensi_gurus   -> users, jadwals
     * pertemuans      -> jadwals
     */
    private function hapusDatasetLama(): void
    {
        $urutan = [
            'nilais',
            'absensi_santris',
            'absensi_gurus',
            'pertemuans',
            'jadwals',
            'santris',
            'kelas',
            'ruangans',
            'mata_pelajarans',
            'users',
        ];

        foreach ($urutan as $table) {
            DB::table($table)->delete();
        }
    }

    // -----------------------------------------------------------------
    // 2. Akun login (1 admin + 5 guru)
    // -----------------------------------------------------------------

    private function buatAkun(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tqa.test'],
            [
                'name' => 'Admin TQA',
                'email_verified_at' => now(),
                'password' => Hash::make(self::PASSWORD),
                'role' => 'admin',
                'nip_nik' => 'ADM-001',
                'mata_pelajaran' => null,
                'jenis_kelamin' => 'laki-laki',
                'status' => 'Aktif',
            ]
        );

        $daftarGuru = [
            [
                'name' => 'Ahmad Fauzan',
                'email' => 'ahmad.fauzan@tqa.test',
                'nip_nik' => 'G-001',
                'jenis_kelamin' => 'laki-laki',
                'mata_pelajaran' => 'Tahsin',
            ],
            [
                'name' => 'Muhammad Ridwan',
                'email' => 'm.ridwan@tqa.test',
                'nip_nik' => 'G-002',
                'jenis_kelamin' => 'laki-laki',
                'mata_pelajaran' => 'Tahfiz',
            ],
            [
                'name' => 'Siti Aisyah',
                'email' => 'siti.aisyah@tqa.test',
                'nip_nik' => 'G-003',
                'jenis_kelamin' => 'perempuan',
                'mata_pelajaran' => 'Tafsir',
            ],
            [
                'name' => 'Abdul Hakim',
                'email' => 'abdul.hakim@tqa.test',
                'nip_nik' => 'G-004',
                'jenis_kelamin' => 'laki-laki',
                'mata_pelajaran' => null,
            ],
            [
                'name' => 'Nur Hidayah',
                'email' => 'nur.hidayah@tqa.test',
                'nip_nik' => 'G-005',
                'jenis_kelamin' => 'perempuan',
                'mata_pelajaran' => null,
            ],
        ];

        foreach ($daftarGuru as $guru) {
            $user = User::updateOrCreate(
                ['email' => $guru['email']],
                [
                    'name' => $guru['name'],
                    'email_verified_at' => now(),
                    'password' => Hash::make(self::PASSWORD),
                    'role' => 'guru',
                    'nip_nik' => $guru['nip_nik'],
                    'mata_pelajaran' => $guru['mata_pelajaran'],
                    'jenis_kelamin' => $guru['jenis_kelamin'],
                    'status' => 'Aktif',
                ]
            );

            $this->guru[$user->name] = ['id' => $user->id, 'nama' => $user->name];
        }
    }

    // -----------------------------------------------------------------
    // 3. Data master
    // -----------------------------------------------------------------

    private function buatRuangan(): void
    {
        $daftar = [
            ['nama_ruangan' => 'R1 - Dalam Masjid', 'keterangan' => 'Ruang utama dalam masjid'],
            ['nama_ruangan' => 'R2 - Luar Masjid', 'keterangan' => 'Area terbuka luar masjid'],
            ['nama_ruangan' => 'R3 - Aula', 'keterangan' => 'Aula serbaguna'],
            ['nama_ruangan' => 'R4 - Ruang Kelas', 'keterangan' => 'Ruang kelas reguler'],
        ];

        foreach ($daftar as $item) {
            $ruangan = Ruangan::updateOrCreate(
                ['nama_ruangan' => $item['nama_ruangan']],
                ['keterangan' => $item['keterangan'], 'status' => 'Tersedia']
            );

            $this->ruangan[$ruangan->nama_ruangan] = ['id' => $ruangan->id, 'nama' => $ruangan->nama_ruangan];
        }
    }

    private function buatMataPelajaran(): void
    {
        $daftar = [
            ['nama' => 'Tahsin', 'deskripsi' => 'Perbaikan bacaan Al-Qur\'an'],
            ['nama' => 'Tahfiz', 'deskripsi' => 'Hafalan Al-Qur\'an'],
            ['nama' => 'Tafsir', 'deskripsi' => 'Pemahaman tafsir Al-Qur\'an'],
            ['nama' => 'Fiqih', 'deskripsi' => 'Fiqih ibadah sehari-hari'],
            ['nama' => 'Akidah', 'deskripsi' => 'Dasar-dasar akidah Islam'],
        ];

        foreach ($daftar as $item) {
            $mapel = MataPelajaran::updateOrCreate(
                ['nama' => $item['nama']],
                ['deskripsi' => $item['deskripsi'], 'status' => 'Aktif']
            );

            $this->mapel[$mapel->nama] = ['id' => $mapel->id, 'nama' => $mapel->nama];
        }
    }

    private function buatKelas(): void
    {
        $daftar = [
            ['nama_kelas' => 'Mubtadi A', 'ruangan' => 'R1 - Dalam Masjid', 'kapasitas' => 20],
            ['nama_kelas' => 'Mubtadi B', 'ruangan' => 'R2 - Luar Masjid', 'kapasitas' => 20],
            ['nama_kelas' => 'Mutawassit A', 'ruangan' => 'R3 - Aula', 'kapasitas' => 25],
            ['nama_kelas' => 'Mutawassit B', 'ruangan' => 'R4 - Ruang Kelas', 'kapasitas' => 25],
            ['nama_kelas' => 'Tsanawiyah A', 'ruangan' => 'R2 - Luar Masjid', 'kapasitas' => 30],
        ];

        foreach ($daftar as $item) {
            $kelas = Kelas::updateOrCreate(
                ['nama_kelas' => $item['nama_kelas']],
                [
                    'ruangan' => $item['ruangan'],
                    'kapasitas' => $item['kapasitas'],
                    'status' => 'Tersedia',
                ]
            );

            $this->kelas[$kelas->nama_kelas] = ['id' => $kelas->id, 'nama' => $kelas->nama_kelas];
        }
    }

    // -----------------------------------------------------------------
    // 4. Santri (6 per kelas)
    // -----------------------------------------------------------------

    private function buatSantri(): void
    {
        $daftar = [
            'Mubtadi A' => [
                'Ahmad Fadil',
                'Bagas Pratama',
                'Citra Lestari',
                'Dimas Saputra',
                'Eka Rahmawati',
                'Farhan Maulana',
            ],
            'Mubtadi B' => [
                'Gita Permata',
                'Hasan Basri',
                'Indah Purnama',
                'Joko Susilo',
                'Kholid Anwar',
                'Laila Fitriani',
            ],
            'Mutawassit A' => [
                'Miftahul Huda',
                'Nabila Zahra',
                'Naufal Hakim',
                'Putri Amelia',
                'Rafi Kurniawan',
                'Salma Aulia',
            ],
            'Mutawassit B' => [
                'Taufik Hidayat',
                'Umi Kalsum',
                'Vina Oktaviani',
                'Wahyu Setiawan',
                'Yulia Sari',
                'Zaki Mubarak',
            ],
            'Tsanawiyah A' => [
                'Aditya Nugraha',
                'Bella Safitri',
                'Candra Wijaya',
                'Dinda Anggraini',
                'Erlangga Putra',
                'Fadhila Rahma',
            ],
        ];

        foreach ($daftar as $kelas => $namaSantri) {
            $this->santri[$kelas] = [];

            foreach ($namaSantri as $nama) {
                $santri = Santri::updateOrCreate(
                    ['nama' => $nama, 'kelas' => $kelas],
                    ['status' => 'Aktif', 'qr_code' => null]
                );

                $this->santri[$kelas][] = ['id' => $santri->id, 'nama' => $santri->nama];
            }
        }
    }

    // -----------------------------------------------------------------
    // 5. Jadwal (10 baris: 2 per guru, 2 per kelas, 5 hari Rabu)
    // -----------------------------------------------------------------

    /**
     * Dataset jadwal. Dibuat static agar bisa diverifikasi tanpa database.
     *
     * @return array<int, array{kelas: string, mapel: string, guru: string, hari: string, waktu_mulai: string, waktu_selesai: string}>
     */
    public static function jadwalDataset(): array
    {
        return [
            // Rabu 07:30-09:00 (R1, R2, R3) - tiga guru berbeda, tiga kelas berbeda
            ['kelas' => 'Mubtadi A', 'mapel' => 'Tahsin', 'guru' => 'Ahmad Fauzan', 'hari' => 'Rabu', 'waktu_mulai' => '07:30', 'waktu_selesai' => '09:00'],
            ['kelas' => 'Mubtadi B', 'mapel' => 'Tahfiz', 'guru' => 'Muhammad Ridwan', 'hari' => 'Rabu', 'waktu_mulai' => '07:30', 'waktu_selesai' => '09:00'],
            ['kelas' => 'Mutawassit A', 'mapel' => 'Tafsir', 'guru' => 'Siti Aisyah', 'hari' => 'Rabu', 'waktu_mulai' => '07:30', 'waktu_selesai' => '09:00'],

            // Rabu 09:15-10:45 (R1, R2) - dua guru sisanya
            ['kelas' => 'Mutawassit B', 'mapel' => 'Fiqih', 'guru' => 'Abdul Hakim', 'hari' => 'Rabu', 'waktu_mulai' => '09:15', 'waktu_selesai' => '10:45'],
            ['kelas' => 'Tsanawiyah A', 'mapel' => 'Akidah', 'guru' => 'Nur Hidayah', 'hari' => 'Rabu', 'waktu_mulai' => '09:15', 'waktu_selesai' => '10:45'],

            // Jadwal kedua setiap guru di hari lain
            ['kelas' => 'Mubtadi A', 'mapel' => 'Akidah', 'guru' => 'Nur Hidayah', 'hari' => 'Senin', 'waktu_mulai' => '07:30', 'waktu_selesai' => '09:00'],
            ['kelas' => 'Mubtadi B', 'mapel' => 'Tafsir', 'guru' => 'Siti Aisyah', 'hari' => 'Senin', 'waktu_mulai' => '09:15', 'waktu_selesai' => '10:45'],
            ['kelas' => 'Mutawassit A', 'mapel' => 'Tahsin', 'guru' => 'Ahmad Fauzan', 'hari' => 'Selasa', 'waktu_mulai' => '07:30', 'waktu_selesai' => '09:00'],
            ['kelas' => 'Mutawassit B', 'mapel' => 'Tahfiz', 'guru' => 'Muhammad Ridwan', 'hari' => 'Kamis', 'waktu_mulai' => '07:30', 'waktu_selesai' => '09:00'],
            ['kelas' => 'Tsanawiyah A', 'mapel' => 'Fiqih', 'guru' => 'Abdul Hakim', 'hari' => 'Selasa', 'waktu_mulai' => '09:15', 'waktu_selesai' => '10:45'],
        ];
    }

    private function buatJadwal(): void
    {
        foreach (self::jadwalDataset() as $item) {
            $jadwal = Jadwal::updateOrCreate(
                [
                    'kelas' => $item['kelas'],
                    'mata_pelajaran' => $item['mapel'],
                    'guru' => $item['guru'],
                    'hari' => $item['hari'],
                    'waktu_mulai' => $item['waktu_mulai'],
                ],
                ['waktu_selesai' => $item['waktu_selesai']]
            );

            $this->jadwal[] = [
                'id' => $jadwal->id,
                'kelas' => $item['kelas'],
                'mapel' => $item['mapel'],
                'guru' => $item['guru'],
                'guru_id' => $this->guru[$item['guru']]['id'],
                'hari' => $item['hari'],
            ];
        }
    }

    // -----------------------------------------------------------------
    // 6. Pertemuan
    // -----------------------------------------------------------------

    /**
     * Tanggal pertemuan mingguan yang sudah diselaraskan dengan hari jadwal.
     * Pertemuan ke-6 hari Rabu = 2026-12-02 (hari ini), sehingga alur
     * scan/manual absensi dapat didemokan.
     *
     * @return array<string, array<int, string>>
     */
    public static function tanggalPertemuan(): array
    {
        return [
            'Senin' => ['2026-10-26', '2026-11-02', '2026-11-09', '2026-11-16', '2026-11-23', '2026-11-30'],
            'Selasa' => ['2026-10-27', '2026-11-03', '2026-11-10', '2026-11-17', '2026-11-24', '2026-12-01'],
            'Rabu' => ['2026-10-28', '2026-11-04', '2026-11-11', '2026-11-18', '2026-11-25', '2026-12-02'],
            'Kamis' => ['2026-10-22', '2026-10-29', '2026-11-05', '2026-11-12', '2026-11-19', '2026-11-26'],
        ];
    }

    private function buatPertemuan(): void
    {
        $tanggal = self::tanggalPertemuan();

        $materi = [
            'Tahsin' => [
                'Makhorijul huruf dan sifat huruf',
                'Huruf hijaiyah bersambung',
                'Hukum bacaan mad',
                'Tanda waqaf dan ibtida',
                'Latihan tartil surah pendek',
                'Evaluasi bacaan Tahsin',
            ],
            'Tahfiz' => [
                'Setoran surah An-Nas',
                'Setoran surah Al-Falaq',
                'Setoran surah Al-Ikhlas',
                'Murajaah surah Al-Kautsar',
                'Setoran surah Al-Maun',
                'Evaluasi hafalan juz 30',
            ],
            'Tafsir' => [
                'Pengantar ilmu tafsir',
                'Tafsir surah Al-Fatihah',
                'Tafsir surah Al-Baqarah ayat 1-5',
                'Asbabun nuzul dan konteks ayat',
                'Tafsir surah Al-Asr',
                'Evaluasi pemahaman tafsir',
            ],
            'Fiqih' => [
                'Rukun Islam dan rukun iman',
                'Thaharah dan wudu',
                'Shalat fardhu dan sunnah',
                'Puasa Ramadhan',
                'Zakat dan sedekah',
                'Evaluasi fiqih ibadah',
            ],
            'Akidah' => [
                'Rukun iman',
                'Iman kepada Allah',
                'Iman kepada malaikat',
                'Iman kepada kitab-kitab',
                'Iman kepada hari akhir',
                'Evaluasi akidah',
            ],
        ];

        foreach ($this->jadwal as $jadwal) {
            foreach ($tanggal[$jadwal['hari']] as $index => $tgl) {
                $ke = $index + 1;

                $pertemuan = Pertemuan::updateOrCreate(
                    ['jadwal_id' => $jadwal['id'], 'pertemuan_ke' => $ke],
                    [
                        'tanggal' => $tgl,
                        'sub_materi' => $materi[$jadwal['mapel']][$index],
                        'qr_token' => null,
                    ]
                );

                $this->pertemuan[$jadwal['id'] . ':' . $ke] = $pertemuan->id;
            }
        }
    }

    // -----------------------------------------------------------------
    // 7. Absensi guru
    // -----------------------------------------------------------------

    private function buatAbsensiGuru(): void
    {
        $tanggal = self::tanggalPertemuan();

        foreach ($this->jadwal as $jadwalIndex => $jadwal) {
            foreach ($tanggal[$jadwal['hari']] as $index => $tgl) {
                $ke = $index + 1;

                $status = 'Hadir';
                if ($jadwalIndex % 3 === 1 && $ke === 3) {
                    $status = 'Izin';
                } elseif ($jadwalIndex % 3 === 1 && $ke === 5) {
                    $status = 'Sakit';
                } elseif ($jadwalIndex % 3 === 2 && $ke === 2) {
                    $status = 'Alpha';
                }

                AbsensiGuru::updateOrCreate(
                    [
                        'user_id' => $jadwal['guru_id'],
                        'jadwal_id' => $jadwal['id'],
                        'tanggal' => $tgl,
                    ],
                    [
                        'status' => $status,
                        'keterangan' => $status === 'Hadir' ? 'Absen via guru' : 'Keterangan admin',
                    ]
                );
            }
        }
    }

    // -----------------------------------------------------------------
    // 8. Absensi santri
    // -----------------------------------------------------------------

    private function buatAbsensiSantri(): void
    {
        $tanggal = self::tanggalPertemuan();

        // Pola status per pertemuan (indeks 0-5 untuk 6 santri).
        $pola = [
            1 => ['Hadir', 'Hadir', 'Hadir', 'Izin', 'Hadir', 'Sakit'],
            2 => ['Hadir', 'Hadir', 'Alfa', 'Hadir', 'Hadir', 'Izin'],
            3 => ['Hadir', 'Sakit', 'Hadir', 'Hadir', 'Izin', 'Hadir'],
            4 => ['Hadir', 'Hadir', 'Hadir', 'Hadir', 'Alfa', 'Hadir'],
            5 => ['Izin', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Sakit'],
        ];

        foreach ($this->jadwal as $jadwal) {
            $santriKelas = $this->santri[$jadwal['kelas']];

            foreach ($tanggal[$jadwal['hari']] as $index => $tgl) {
                $ke = $index + 1;
                $pertemuanId = $this->pertemuan[$jadwal['id'] . ':' . $ke];

                // Pertemuan 1-5: seluruh santri kelas.
                if ($ke <= 5) {
                    foreach ($santriKelas as $posisi => $santri) {
                        AbsensiSantri::updateOrCreate(
                            ['pertemuan_id' => $pertemuanId, 'santri_id' => $santri['id']],
                            ['status' => $pola[$ke][$posisi], 'keterangan' => 'Input Manual']
                        );
                    }

                    continue;
                }

                // Pertemuan 6 hanya untuk jadwal Rabu (hari ini): 3 santri pertama via scan.
                if ($jadwal['hari'] === 'Rabu') {
                    foreach (array_slice($santriKelas, 0, 3) as $santri) {
                        AbsensiSantri::updateOrCreate(
                            ['pertemuan_id' => $pertemuanId, 'santri_id' => $santri['id']],
                            ['status' => 'Hadir', 'keterangan' => 'Scan QR']
                        );
                    }
                }
            }
        }
    }

    // -----------------------------------------------------------------
    // 9. Nilai
    // -----------------------------------------------------------------

    private function buatNilai(): void
    {
        foreach ($this->jadwal as $jadwalIndex => $jadwal) {
            foreach ($this->santri[$jadwal['kelas']] as $posisi => $santri) {
                $nilai = 70 + (($posisi * 7 + $jadwalIndex * 11) % 29);

                Nilai::updateOrCreate(
                    ['santri_id' => $santri['id'], 'jadwal_id' => $jadwal['id']],
                    ['nilai' => $nilai]
                );
            }
        }
    }
}
