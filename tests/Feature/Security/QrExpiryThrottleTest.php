<?php

namespace Tests\Feature\Security;

use App\Models\Jadwal;
use App\Models\Pertemuan;
use App\Models\Santri;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Fase 2D-6 Tahap 3: expiry qr_token pertemuan dan throttle route scan.
 */
class QrExpiryThrottleTest extends TestCase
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

    private function pertemuan(Jadwal $jadwal, mixed $expiresAt = null): Pertemuan
    {
        return Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'tanggal' => now()->toDateString(),
            'pertemuan_ke' => 1,
            'qr_token' => Str::random(40),
            'qr_token_expires_at' => $expiresAt,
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

    // ---------------------------------------------------------
    // 1. Token pertemuan valid & belum kedaluwarsa
    // ---------------------------------------------------------

    public function test_qr_pertemuan_belum_kedaluwarsa_tetap_berfungsi(): void
    {
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal, now()->addHour());

        $this->get('/absensi/scan/'.$pertemuan->qr_token)
            ->assertOk()
            ->assertSee('Absensi Santri');
    }

    // ---------------------------------------------------------
    // 2. Token pertemuan sudah kedaluwarsa
    // ---------------------------------------------------------

    public function test_qr_pertemuan_kedaluwarsa_ditolak(): void
    {
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal, now()->subMinute());

        $this->get('/absensi/scan/'.$pertemuan->qr_token)
            ->assertOk()
            ->assertSee('kedaluwarsa');
    }

    // ---------------------------------------------------------
    // 3. QR santri tidak terpengaruh expiry token pertemuan
    // ---------------------------------------------------------

    public function test_qr_santri_tetap_berfungsi_meski_token_pertemuan_kedaluwarsa(): void
    {
        $santri = $this->santri();
        $jadwal = $this->jadwal();
        $this->pertemuan($jadwal, now()->subMinute());

        $this->get('/absensi/scan/santri/'.$santri->qr_code)
            ->assertOk()
            ->assertSee('Ahmad Fadil')
            ->assertSee('Tahsin');
    }

    // ---------------------------------------------------------
    // 4. Throttle 30 request per menit
    // ---------------------------------------------------------

    public function test_scan_dibatasi_30_request_per_menit(): void
    {
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal, now()->addHour());

        $url = '/absensi/scan/'.$pertemuan->qr_token;

        for ($i = 0; $i < 30; $i++) {
            $this->get($url)->assertOk();
        }

        $this->get($url)->assertStatus(429);
    }
}
