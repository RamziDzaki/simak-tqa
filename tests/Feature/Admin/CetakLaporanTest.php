<?php

namespace Tests\Feature\Admin;

use App\Models\AbsensiSantri;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Pertemuan;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CetakLaporanTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'Aktif',
        ]);
    }

    private function guru(string $name = 'Ustadz A'): User
    {
        return User::factory()->create([
            'name' => $name,
            'role' => 'guru',
            'status' => 'Aktif',
        ]);
    }

    private function jadwal(string $mapel, string $kelas = 'Kelas A', string $guru = 'Ustadz A'): Jadwal
    {
        return Jadwal::create([
            'kelas' => $kelas,
            'mata_pelajaran' => $mapel,
            'guru' => $guru,
            'hari' => 'Senin',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
        ]);
    }

    private function pertemuan(Jadwal $jadwal, int $ke = 1, string $tanggal = '2026-11-01'): Pertemuan
    {
        return Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'tanggal' => $tanggal,
            'pertemuan_ke' => $ke,
        ]);
    }

    private function santri(string $nama, string $kelas = 'Kelas A', string $status = 'Aktif'): Santri
    {
        return Santri::create([
            'nama' => $nama,
            'kelas' => $kelas,
            'status' => $status,
            'qr_code' => 'QR-'.str()->slug($nama),
        ]);
    }

    private function skenario(): array
    {
        $this->guru();

        $jadwalTahsin = $this->jadwal('Tahsin');
        $jadwalFiqih = $this->jadwal('Fiqih');

        $pertemuanTahsin = $this->pertemuan($jadwalTahsin, 1, '2026-11-01');
        $pertemuanFiqih = $this->pertemuan($jadwalFiqih, 2, '2026-11-08');

        $ahmad = $this->santri('Ahmad Fauzi');
        $budi = $this->santri('Budi Nonaktif', 'Kelas A', 'Nonaktif');
        $cahya = $this->santri('Cahya Kelas B', 'Kelas B');

        AbsensiSantri::create(['pertemuan_id' => $pertemuanTahsin->id, 'santri_id' => $ahmad->id, 'status' => 'Hadir']);
        AbsensiSantri::create(['pertemuan_id' => $pertemuanFiqih->id, 'santri_id' => $ahmad->id, 'status' => 'Alfa']);
        AbsensiSantri::create(['pertemuan_id' => $pertemuanTahsin->id, 'santri_id' => $budi->id, 'status' => 'Sakit']);
        AbsensiSantri::create(['pertemuan_id' => $pertemuanTahsin->id, 'santri_id' => $cahya->id, 'status' => 'Izin']);

        Nilai::create(['santri_id' => $ahmad->id, 'jadwal_id' => $jadwalTahsin->id, 'nilai' => 80]);
        Nilai::create(['santri_id' => $ahmad->id, 'jadwal_id' => $jadwalFiqih->id, 'nilai' => 90]);

        return compact('ahmad', 'budi', 'cahya', 'jadwalTahsin', 'jadwalFiqih');
    }

    // ---------------------------------------------------------
    // Cetak rekap kehadiran santri
    // ---------------------------------------------------------

    public function test_admin_dapat_mencetak_rekap_kehadiran_santri(): void
    {
        $this->skenario();
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get('/admin/absensi-santri/cetak')
            ->assertOk()
            ->assertSee('Rekap Kehadiran Santri')
            ->assertSee('Ahmad Fauzi')
            ->assertSee('Budi Nonaktif')
            ->assertSee('Cahya Kelas B')
            ->assertSee('Nonaktif')
            ->assertSee('Aktif');
    }

    public function test_cetak_kehadiran_santri_mengikuti_filter_kelas_dan_mapel(): void
    {
        $this->skenario();
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get('/admin/absensi-santri/cetak?kelas=Kelas+A')
            ->assertOk()
            ->assertSee('Ahmad Fauzi')
            ->assertSee('Budi Nonaktif')
            ->assertDontSee('Cahya Kelas B');

        $this->actingAs($admin)
            ->get('/admin/absensi-santri/cetak?mata_pelajaran=Tahsin')
            ->assertOk()
            ->assertSee('Ahmad Fauzi')
            ->assertSee('Tahsin');
    }

    // ---------------------------------------------------------
    // Cetak nilai
    // ---------------------------------------------------------

    public function test_admin_dapat_mencetak_nilai_landscape_dengan_tanda_strip(): void
    {
        $this->skenario();
        $admin = $this->admin();

        $response = $this->actingAs($admin)
            ->get('/admin/nilai/cetak')
            ->assertOk()
            ->assertSee('Rekap Nilai Santri')
            ->assertSee('Ahmad Fauzi')
            ->assertSee('Budi Nonaktif')
            ->assertSee('Nonaktif')
            ->assertSee('Tahsin')
            ->assertSee('Fiqih')
            ->assertSee('80')
            ->assertSee('90');

        $this->assertStringContainsString('size: A4 landscape', $response->getContent());
        $this->assertMatchesRegularExpression('/<td class="col-mapel">-<\/td>/', $response->getContent());
    }

    public function test_cetak_nilai_mengikuti_filter_mapel_dan_kelas(): void
    {
        $this->skenario();
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get('/admin/nilai/cetak?mata_pelajaran=Tahsin')
            ->assertOk()
            ->assertSee('Tahsin')
            ->assertDontSee('Fiqih')
            ->assertSee('80');

        $this->actingAs($admin)
            ->get('/admin/nilai/cetak?kelas=Kelas+B')
            ->assertOk()
            ->assertSee('Cahya Kelas B')
            ->assertDontSee('Ahmad Fauzi');
    }

    // ---------------------------------------------------------
    // Filter visual tahun/semester serta filter jadwal guru tidak dikirim ke backend.
    // ---------------------------------------------------------

    public function test_report_filters_only_submit_supported_backend_parameters(): void
    {
        $data = $this->skenario();
        $admin = $this->admin();

        $jadwalGenap = $this->jadwal('Aqidah');
        $pertemuanGenap2026 = $this->pertemuan($jadwalGenap, 1, '2026-03-08');
        $pertemuanGenap2025 = $this->pertemuan($jadwalGenap, 2, '2025-03-08');
        AbsensiSantri::create([
            'pertemuan_id' => $pertemuanGenap2026->id,
            'santri_id' => $data['ahmad']->id,
            'status' => 'Hadir',
        ]);
        AbsensiSantri::create([
            'pertemuan_id' => $pertemuanGenap2025->id,
            'santri_id' => $data['budi']->id,
            'status' => 'Sakit',
        ]);

        $this->actingAs($admin)
            ->get('/admin/absensi-santri')
            ->assertOk()
            ->assertSee('Cari Kelas...')
            ->assertSee('KELAS A - TAHSIN')
            ->assertSee('KELAS A - AQIDAH')
            ->assertSee('name="semester"', false)
            ->assertDontSee('Cari Nama Santri...')
            ->assertDontSee('Export');

        $this->actingAs($admin)
            ->get('/admin/absensi-santri?semester=Genap')
            ->assertOk()
            ->assertSee('KELAS A - AQIDAH')
            ->assertDontSee('KELAS A - TAHSIN')
            ->assertDontSee('KELAS A - FIQIH');

        $detailResponse = $this->actingAs($admin)
            ->get('/admin/absensi-santri/'.$jadwalGenap->id.'?'.http_build_query([
                'tahun' => 2026,
                'semester' => 'Genap',
            ]))
            ->assertOk()
            ->assertSee('Cari Nama Santri...')
            ->assertSee('Export')
            ->assertSee('name="tahun"', false)
            ->assertSee('name="semester"', false)
            ->assertDontSee('/admin/absensi-santri/cetak', false);

        $this->assertMatchesRegularExpression(
            '/<td class="student-name">Ahmad Fauzi<\/td>\s*<td>Kelas A<\/td>\s*<td>1<\/td>\s*<td>0<\/td>\s*<td>0<\/td>\s*<td>0<\/td>/',
            $detailResponse->getContent()
        );

        $exportResponse = $this->actingAs($admin)
            ->get('/admin/absensi-santri/export?'.http_build_query([
                'kelas' => 'Kelas A',
                'mata_pelajaran' => 'Aqidah',
                'tahun' => 2026,
                'semester' => 'Genap',
            ]))
            ->assertOk();
        $csv = $exportResponse->streamedContent();
        $this->assertStringContainsString('"Ahmad Fauzi";"Kelas A";1;0;0;0', $csv);
        $this->assertStringContainsString('"Budi Nonaktif";"Kelas A";0;0;0;0', $csv);

        $this->actingAs($admin)
            ->get('/admin/nilai')
            ->assertOk()
            ->assertSee('Kelola dan Lihat Data Nilai Santri')
            ->assertSee('Cari Kelas...')
            ->assertSee('Tahun')
            ->assertSee('Semester')
            ->assertSee('name="tahun"', false)
            ->assertSee('name="semester"', false)
            ->assertDontSee('Daftar Nilai Santri');

        $this->actingAs($admin)
            ->get('/admin/absensi-guru')
            ->assertOk()
            ->assertSee('Cari Nama Guru...')
            ->assertSee('Hari')
            ->assertSee('Semester')
            ->assertSee('Tampilkan')
            ->assertDontSee('name="hari"', false)
            ->assertDontSee('name="semester"', false);
    }

    public function test_nilai_detail_shows_all_subject_scores_with_a_subject_filter_selected(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'Mutawassit A']);
        $santri = $this->santri('Santri Contoh', 'Mutawassit A');
        $scores = ['Tahsin' => 100, 'Tahfiz' => 85, 'Tafsir' => 90];

        foreach ($scores as $mapel => $score) {
            $jadwal = $this->jadwal($mapel, 'Mutawassit A');
            $this->pertemuan($jadwal, 1, '2026-10-10');
            Nilai::create([
                'santri_id' => $santri->id,
                'jadwal_id' => $jadwal->id,
                'nilai' => $score,
            ]);
        }

        $response = $this->actingAs($this->admin())
            ->get(route('admin.nilai.detail', [
                'kelas' => $kelas->id,
                'mata_pelajaran' => 'Tahsin',
                'tahun' => '2026',
                'semester' => 'Ganjil',
            ]))
            ->assertOk()
            ->assertSee('Tahsin')
            ->assertSee('Tahfiz')
            ->assertSee('Tafsir');

        $this->assertMatchesRegularExpression(
            '/<td class="student-name">Santri Contoh<\/td>\s*<td>100<\/td>\s*<td>85<\/td>\s*<td>90<\/td>/',
            $response->getContent()
        );
    }

    public function test_nilai_uses_meeting_period_for_detail_export_and_print(): void
    {
        $data = $this->skenario();
        $kelasA = Kelas::create(['nama_kelas' => 'Kelas A']);
        $kelasB = Kelas::create(['nama_kelas' => 'Kelas B']);

        $jadwalAqidah = $this->jadwal('Aqidah', 'Kelas A');
        $this->pertemuan($jadwalAqidah, 1, '2026-03-08');
        Nilai::create([
            'santri_id' => $data['ahmad']->id,
            'jadwal_id' => $jadwalAqidah->id,
            'nilai' => 60,
            'created_at' => '2026-11-20 00:00:00',
            'updated_at' => '2026-11-20 00:00:00',
        ]);

        $jadwalKelasB = $this->jadwal('Tahsin', 'Kelas B', 'Ustadz B');
        $this->pertemuan($jadwalKelasB, 1, '2026-10-10');
        Nilai::create([
            'santri_id' => $data['cahya']->id,
            'jadwal_id' => $jadwalKelasB->id,
            'nilai' => 85,
        ]);

        $admin = $this->admin();

        $this->actingAs($admin)
            ->get('/admin/nilai?'.http_build_query([
                'tahun' => '2026',
                'semester' => 'Ganjil',
            ]))
            ->assertOk()
            ->assertSee('KELAS A')
            ->assertSee('KELAS B')
            ->assertSee(route('admin.nilai.detail', $kelasA), false);

        $this->actingAs($admin)
            ->get('/admin/nilai/'.$kelasA->id.'?'.http_build_query([
                'tahun' => '2026',
                'semester' => 'Genap',
            ]))
            ->assertOk()
            ->assertSee('Ahmad Fauzi')
            ->assertSee('Budi Nonaktif')
            ->assertDontSee('Cahya Kelas B');

        $export = $this->actingAs($admin)
            ->get('/admin/nilai/export?'.http_build_query([
                'kelas' => 'Kelas A',
                'tahun' => '2026',
                'semester' => 'Genap',
            ]))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('Aqidah', $export);
        $this->assertStringNotContainsString('Tahsin', $export);
        $this->assertStringNotContainsString('Fiqih', $export);

        $this->actingAs($admin)
            ->get('/admin/nilai/cetak?'.http_build_query([
                'kelas' => 'Kelas A',
                'tahun' => '2026',
                'semester' => 'Genap',
            ]))
            ->assertOk()
            ->assertSee('Aqidah')
            ->assertSee('Genap')
            ->assertDontSee('Tahsin');
    }

    // ---------------------------------------------------------
    // Otorisasi
    // ---------------------------------------------------------

    public function test_tamu_diarahkan_ke_login_untuk_cetak_admin(): void
    {
        $this->get('/admin/absensi-santri/cetak')->assertRedirect('/login');
        $this->get('/admin/nilai/cetak')->assertRedirect('/login');
    }

    public function test_guru_tidak_dapat_membuka_cetak_admin(): void
    {
        $guru = $this->guru();

        $this->actingAs($guru)
            ->get('/admin/absensi-santri/cetak')
            ->assertRedirect('/guru/dashboard')
            ->assertSessionHas('akses_ditolak');

        $this->actingAs($guru)
            ->get('/admin/nilai/cetak')
            ->assertRedirect('/guru/dashboard')
            ->assertSessionHas('akses_ditolak');
    }
}
