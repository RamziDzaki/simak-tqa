<?php

namespace Tests\Feature\Security;

use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Nomor 4: route scan publik lama dinonaktifkan.
 * QR santri hanya dipakai oleh guru melalui kamera in-app. Halaman QR di
 * admin tetap berfungsi dan bisa dicetak.
 */
class QrSantriTest extends TestCase
{
    use RefreshDatabase;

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
    // 1. Semua route scan publik lama tidak bisa diakses
    // ---------------------------------------------------------

    public function test_route_scan_qr_pertemuan_publik_tidak_bisa_diakses(): void
    {
        $this->get('/absensi/scan/token-apa-saja')->assertNotFound();
        $this->post('/absensi/scan/token-apa-saja')->assertNotFound();
    }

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
