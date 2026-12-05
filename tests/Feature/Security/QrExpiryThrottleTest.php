<?php

namespace Tests\Feature\Security;

use App\Models\Jadwal;
use App\Models\Pertemuan;
use App\Models\Santri;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Nomor 4: route publik lama dinonaktifkan, dan endpoint scan guru dibatasi
 * 60 request per menit.
 */
class QrExpiryThrottleTest extends TestCase
{
    use RefreshDatabase;

    private function guru(): User
    {
        return User::factory()->create([
            'name' => 'Guru Scan',
            'role' => 'guru',
            'status' => 'Aktif',
        ]);
    }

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

    private function pertemuan(Jadwal $jadwal, mixed $expiresAt = null): Pertemuan
    {
        return Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'tanggal' => Carbon::now('Asia/Jakarta')->toDateString(),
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
    // 1. Route QR pertemuan lama tidak bisa diakses, valid maupun expired
    // ---------------------------------------------------------

    public function test_route_qr_pertemuan_lama_tidak_bisa_diakses(): void
    {
        $jadwal = $this->jadwal();
        $valid = $this->pertemuan($jadwal, now()->addHour());
        $kedaluwarsa = $this->pertemuan($jadwal, now()->subMinute());

        $this->get('/absensi/scan/'.$valid->qr_token)->assertNotFound();
        $this->get('/absensi/scan/'.$kedaluwarsa->qr_token)->assertNotFound();
        $this->post('/absensi/scan/'.$valid->qr_token)->assertNotFound();
    }

    // ---------------------------------------------------------
    // 2. Route QR santri lama tidak bisa diakses
    // ---------------------------------------------------------

    public function test_route_qr_santri_lama_tidak_bisa_diakses(): void
    {
        $santri = $this->santri();

        $this->get('/absensi/scan/santri/'.$santri->qr_code)->assertNotFound();
        $this->post('/absensi/scan/santri/'.$santri->qr_code)->assertNotFound();
    }

    // ---------------------------------------------------------
    // 3. Endpoint scan guru dibatasi 60 request per menit
    // ---------------------------------------------------------

    public function test_endpoint_scan_guru_dibatasi_60_request_per_menit(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);

        $url = '/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/scan';

        for ($i = 0; $i < 60; $i++) {
            $this->actingAs($guru)
                ->postJson($url, ['qr' => 'SANTRI-TIDAK-ADA'])
                ->assertNotFound();
        }

        $this->actingAs($guru)
            ->postJson($url, ['qr' => 'SANTRI-TIDAK-ADA'])
            ->assertStatus(429);
    }
}
