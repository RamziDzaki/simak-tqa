<?php

namespace Tests\Feature\Security;

use App\Models\Jadwal;
use App\Models\Pertemuan;
use App\Models\Santri;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Absensi QR: santri memindai QR pertemuan yang ditampilkan guru lalu
 * memilih namanya (tanpa akun). QR kartu santri tetap hanya untuk kamera
 * in-app guru, bukan endpoint publik.
 */
class QrSantriTest extends TestCase
{
    use RefreshDatabase;

    private function jadwal(string $kelas = 'Mubtadi A'): Jadwal
    {
        return Jadwal::create([
            'kelas' => $kelas,
            'mata_pelajaran' => 'Tahsin',
            'guru' => 'Guru Scan',
            'hari' => 'Senin',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
        ]);
    }

    private function pertemuan(Jadwal $jadwal): Pertemuan
    {
        return Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'tanggal' => Carbon::now('Asia/Jakarta')->toDateString(),
            'pertemuan_ke' => 1,
        ]);
    }

    private function santri(string $qr = 'SANTRI-00001'): Santri
    {
        return Santri::create([
            'nama' => 'Ahmad Fadil',
            'kelas' => 'Mubtadi A',
            'status' => 'Aktif',
            'qr_code' => $qr,
        ]);
    }

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'Aktif',
        ]);
    }

    // ---------------------------------------------------------
    // 1. Route lama (santri QR publik) tidak bisa diakses
    // ---------------------------------------------------------

    public function test_route_scan_qr_santri_publik_tidak_bisa_diakses(): void
    {
        $santri = $this->santri();

        $this->get('/absensi/scan/santri/'.$santri->qr_code)->assertNotFound();
        $this->post('/absensi/scan/santri/'.$santri->qr_code, [
            'pertemuan_id' => 1,
        ])->assertNotFound();
    }

    public function test_route_publik_lama_tidak_mencatat_absensi(): void
    {
        $santri = $this->santri();

        $this->post('/absensi/scan/santri/'.$santri->qr_code, [
            'pertemuan_id' => 1,
        ])->assertNotFound();

        $this->assertDatabaseCount('absensi_santris', 0);
    }

    // ---------------------------------------------------------
    // 2. Halaman QR santri di admin tetap berfungsi
    // ---------------------------------------------------------

    public function test_admin_dapat_membuka_dan_mencetak_qr_santri(): void
    {
        $admin = $this->admin();
        $santri = Santri::create([
            'nama' => 'Ahmad Fadil',
            'kelas' => 'Mubtadi A',
            'status' => 'Aktif',
            'qr_code' => null,
        ]);

        $this->actingAs($admin)
            ->get('/admin/santri/'.$santri->id.'/qr')
            ->assertOk()
            ->assertSee('QR Code Santri')
            ->assertSee('Ahmad Fadil')
            ->assertSee('Cetak QR')
            ->assertSee('SANTRI-'.str_pad((string) $santri->id, 5, '0', STR_PAD_LEFT));

        $santri->refresh();
        $this->assertSame(
            'SANTRI-'.str_pad((string) $santri->id, 5, '0', STR_PAD_LEFT),
            $santri->qr_code
        );
    }

    public function test_halaman_qr_santri_admin_butuh_login(): void
    {
        $santri = $this->santri();

        $this->get('/admin/santri/'.$santri->id.'/qr')
            ->assertRedirect('/login');
    }
}