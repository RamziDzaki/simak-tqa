<?php

namespace Tests\Feature\Security;

use App\Models\Jadwal;
use App\Models\Pertemuan;
use App\Models\Santri;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Fase 2D-6 Tahap 2: route terpisah untuk QR santri.
 * QR santri (santris.qr_code) tidak lagi dianggap sebagai qr_token pertemuan.
 */
class QrSantriTest extends TestCase
{
    use RefreshDatabase;

    private function jadwal(string $kelas = 'Mubtadi A'): Jadwal
    {
        return Jadwal::create([
            'kelas' => $kelas,
            'mata_pelajaran' => 'Tahsin',
            'guru' => 'Guru Uji',
            'hari' => 'Senin',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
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

    private function pertemuan(Jadwal $jadwal, ?string $tanggal = null, ?string $token = null): Pertemuan
    {
        return Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'tanggal' => $tanggal ?? now()->toDateString(),
            'pertemuan_ke' => 1,
            'qr_token' => $token,
        ]);
    }

    // ---------------------------------------------------------
    // 1. Scan QR santri valid
    // ---------------------------------------------------------

    public function test_scan_qr_santri_valid_menampilkan_daftar_pertemuan(): void
    {
        $santri = $this->santri();
        $jadwal = $this->jadwal();
        $this->pertemuan($jadwal);

        $this->get('/absensi/scan/santri/'.$santri->qr_code)
            ->assertOk()
            ->assertSee('Ahmad Fadil')
            ->assertSee('Tahsin')
            ->assertSee('Guru Uji');
    }

    // ---------------------------------------------------------
    // 2. QR santri tidak dikenal
    // ---------------------------------------------------------

    public function test_scan_qr_santri_tidak_dikenal_menampilkan_pesan_error(): void
    {
        $this->get('/absensi/scan/santri/SANTRI-TIDAK-ADA')
            ->assertOk()
            ->assertSee('tidak dikenali');
    }

    // ---------------------------------------------------------
    // 3. Tidak ada pertemuan hari ini
    // ---------------------------------------------------------

    public function test_scan_qr_santri_tanpa_pertemuan_hari_ini_menampilkan_pesan(): void
    {
        $santri = $this->santri();
        $jadwal = $this->jadwal();
        $this->pertemuan($jadwal, now()->addDay()->toDateString());

        $this->get('/absensi/scan/santri/'.$santri->qr_code)
            ->assertOk()
            ->assertSee('Tidak ada pertemuan hari ini');
    }

    // ---------------------------------------------------------
    // 4. Simpan absensi via QR santri
    // ---------------------------------------------------------

    public function test_simpan_absensi_qr_santri_membuat_satu_baris(): void
    {
        $santri = $this->santri();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);

        $this->post('/absensi/scan/santri/'.$santri->qr_code, [
            'pertemuan_id' => $pertemuan->id,
        ])
            ->assertOk()
            ->assertSee('Absensi berhasil dicatat');

        $this->assertDatabaseCount('absensi_santris', 1);
        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $santri->id,
            'status' => 'Hadir',
            'keterangan' => 'Scan QR Santri',
        ]);
    }

    // ---------------------------------------------------------
    // 5. Simpan dua kali tetap satu baris
    // ---------------------------------------------------------

    public function test_simpan_absensi_qr_santri_dua_kali_tetap_satu_baris(): void
    {
        $santri = $this->santri();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);

        $url = '/absensi/scan/santri/'.$santri->qr_code;

        $this->post($url, ['pertemuan_id' => $pertemuan->id])
            ->assertOk()
            ->assertSee('Absensi berhasil dicatat');

        $this->post($url, ['pertemuan_id' => $pertemuan->id])
            ->assertOk()
            ->assertSee('sudah absen');

        $this->assertDatabaseCount('absensi_santris', 1);
        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $santri->id,
            'status' => 'Hadir',
        ]);
    }

    // ---------------------------------------------------------
    // 6. QR pertemuan lama tetap berfungsi
    // ---------------------------------------------------------

    public function test_route_qr_pertemuan_lama_tetap_berfungsi(): void
    {
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal, null, Str::random(40));

        $this->get('/absensi/scan/'.$pertemuan->qr_token)
            ->assertOk()
            ->assertSee('Absensi Santri');
    }
}
