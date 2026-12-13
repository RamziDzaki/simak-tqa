<?php

namespace Tests\Feature\Admin;

use App\Models\AbsensiSantri;
use App\Models\Jadwal;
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
        $this->skenario();
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get('/admin/absensi-santri')
            ->assertOk()
            ->assertSee('Cari Nama Santri...')
            ->assertSee('Export')
            ->assertDontSee('name="tahun"', false)
            ->assertDontSee('name="semester"', false)
            ->assertDontSee('/admin/absensi-santri/cetak', false);

        $this->actingAs($admin)
            ->get('/admin/nilai')
            ->assertOk()
            ->assertSee('Daftar Nilai Santri')
            ->assertSee('Tahun')
            ->assertSee('Semester')
            ->assertSee('Export')
            ->assertDontSee('name="tahun"', false)
            ->assertDontSee('name="semester"', false)
            ->assertDontSee('/admin/nilai/cetak', false);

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
