<?php

namespace Tests\Feature\Guru;

use App\Models\Jadwal;
use App\Models\Pertemuan;
use App\Models\Santri;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Nomor 4: guru memindai QR santri melalui kamera in-app.
 * Endpoint hanya untuk guru pemilik jadwal, menolak kelas lain, QR asing,
 * santri nonaktif, dan scan ganda.
 */
class ScanAbsensiSantriTest extends TestCase
{
    use RefreshDatabase;

    private function guru(string $name = 'Guru Scan'): User
    {
        return User::factory()->create([
            'name' => $name,
            'role' => 'guru',
            'status' => 'Aktif',
        ]);
    }

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'Aktif',
        ]);
    }

    private function jadwal(string $guru = 'Guru Scan', string $kelas = 'Mubtadi A'): Jadwal
    {
        return Jadwal::create([
            'kelas' => $kelas,
            'mata_pelajaran' => 'Tahsin',
            'guru' => $guru,
            'hari' => 'Senin',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
        ]);
    }

    private function pertemuan(Jadwal $jadwal, ?string $tanggal = null): Pertemuan
    {
        return Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'tanggal' => $tanggal ?? Carbon::now('Asia/Jakarta')->toDateString(),
            'pertemuan_ke' => 1,
        ]);
    }

    private function santri(
        string $qr = 'SANTRI-00001',
        string $kelas = 'Mubtadi A',
        string $status = 'Aktif'
    ): Santri {
        return Santri::create([
            'nama' => 'Ahmad Fadil',
            'kelas' => $kelas,
            'status' => $status,
            'qr_code' => $qr,
        ]);
    }

    private function url(Jadwal $jadwal, Pertemuan $pertemuan): string
    {
        return '/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/scan';
    }

    // ---------------------------------------------------------
    // 1. Guru pemilik scan QR valid (kode mentah)
    // ---------------------------------------------------------

    public function test_guru_pemilik_scan_qr_mentah_mencatat_hadir(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);
        $santri = $this->santri();

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => $santri->qr_code])
            ->assertCreated()
            ->assertJson([
                'status' => 'success',
                'santri' => [
                    'id' => $santri->id,
                    'nama' => $santri->nama,
                    'kelas' => $santri->kelas,
                ],
                'absensi' => [
                    'status' => 'Hadir',
                    'keterangan' => 'Scan QR Santri',
                ],
                'hadir' => 1,
                'total' => 1,
            ]);

        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $santri->id,
            'status' => 'Hadir',
            'keterangan' => 'Scan QR Santri',
        ]);
    }

    // ---------------------------------------------------------
    // 2. QR berisi URL lengkap (format lama) tetap diterima
    // ---------------------------------------------------------

    public function test_qr_berisi_url_lengkap_tetap_diterima(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);
        $santri = $this->santri();

        $isiQr = url('/absensi/scan/santri/'.$santri->qr_code);

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => $isiQr])
            ->assertCreated()
            ->assertJson(['status' => 'success']);

        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $santri->id,
        ]);
    }

    // ---------------------------------------------------------
    // 3. QR tidak dikenal
    // ---------------------------------------------------------

    public function test_qr_tidak_dikenal_ditolak(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => 'SANTRI-TIDAK-ADA'])
            ->assertNotFound()
            ->assertJson([
                'status' => 'error',
                'message' => 'QR Code santri tidak dikenali.',
            ]);

        $this->assertDatabaseCount('absensi_santris', 0);
    }

    // ---------------------------------------------------------
    // 4. Santri kelas lain
    // ---------------------------------------------------------

    public function test_santri_kelas_lain_ditolak(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);
        $santri = $this->santri('SANTRI-00002', 'Mubtadi B');

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => $santri->qr_code])
            ->assertStatus(422)
            ->assertJson([
                'status' => 'error',
                'message' => 'Santri ini bukan anggota kelas Mubtadi A.',
            ]);

        $this->assertDatabaseCount('absensi_santris', 0);
    }

    // ---------------------------------------------------------
    // 5. Scan ganda tidak membuat baris baru
    // ---------------------------------------------------------

    public function test_scan_ganda_hanya_menyimpan_satu_baris(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);
        $santri = $this->santri();

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => $santri->qr_code])
            ->assertCreated();

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => $santri->qr_code])
            ->assertOk()
            ->assertJson([
                'status' => 'info',
                'absensi' => ['status' => 'Hadir'],
            ]);

        $this->assertDatabaseCount('absensi_santris', 1);
    }

    // ---------------------------------------------------------
    // 6. Status manual tidak tertimpa scan
    // ---------------------------------------------------------

    public function test_scan_tidak_menimpa_status_manual(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);
        $santri = $this->santri();

        $this->actingAs($guru)
            ->post('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual', [
                'status' => [$santri->id => 'Izin'],
            ])
            ->assertRedirect();

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => $santri->qr_code])
            ->assertOk()
            ->assertJson([
                'status' => 'info',
                'absensi' => ['status' => 'Izin'],
            ]);

        $this->assertDatabaseCount('absensi_santris', 1);
        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $santri->id,
            'status' => 'Izin',
            'keterangan' => 'Input Manual',
        ]);
    }

    // ---------------------------------------------------------
    // 7. Guru lain tidak boleh memakai endpoint
    // ---------------------------------------------------------

    public function test_guru_lain_ditolak(): void
    {
        $guruLain = $this->guru('Guru Lain');
        $jadwal = $this->jadwal('Guru Scan');
        $pertemuan = $this->pertemuan($jadwal);
        $santri = $this->santri();

        $this->actingAs($guruLain)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => $santri->qr_code])
            ->assertForbidden();

        $this->assertDatabaseCount('absensi_santris', 0);
    }

    // ---------------------------------------------------------
    // 8. Admin tidak boleh memakai area guru
    // ---------------------------------------------------------

    public function test_admin_tidak_bisa_memakai_endpoint_guru(): void
    {
        $admin = $this->admin();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);
        $santri = $this->santri();

        $this->actingAs($admin)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => $santri->qr_code])
            ->assertForbidden();

        $this->assertDatabaseCount('absensi_santris', 0);
    }

    // ---------------------------------------------------------
    // 9. Pertemuan bukan milik jadwal
    // ---------------------------------------------------------

    public function test_pertemuan_milik_jadwal_lain_ditolak(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $jadwalLain = $this->jadwal('Guru Scan', 'Mubtadi B');
        $pertemuanLain = $this->pertemuan($jadwalLain);
        $santri = $this->santri();

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuanLain), ['qr' => $santri->qr_code])
            ->assertNotFound();

        $this->assertDatabaseCount('absensi_santris', 0);
    }

    // ---------------------------------------------------------
    // 10. Tanggal pertemuan bukan hari ini
    // ---------------------------------------------------------

    public function test_tanggal_pertemuan_bukan_hari_ini_ditolak(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal, Carbon::now('Asia/Jakarta')->subDay()->toDateString());
        $santri = $this->santri();

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => $santri->qr_code])
            ->assertStatus(422)
            ->assertJson([
                'status' => 'error',
                'message' => 'Absensi hanya bisa dilakukan pada tanggal pertemuan.',
            ]);

        $this->assertDatabaseCount('absensi_santris', 0);
    }

    // ---------------------------------------------------------
    // 11. QR kosong / terlalu panjang
    // ---------------------------------------------------------

    public function test_qr_kosong_ditolak(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors('qr');
    }

    public function test_qr_terlalu_panjang_ditolak(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => str_repeat('A', 2049)])
            ->assertStatus(422)
            ->assertJsonValidationErrors('qr');
    }

    // ---------------------------------------------------------
    // 12. Santri nonaktif ditolak
    // ---------------------------------------------------------

    public function test_santri_nonaktif_ditolak(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);
        $santri = $this->santri('SANTRI-00003', 'Mubtadi A', 'Nonaktif');

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => $santri->qr_code])
            ->assertStatus(422)
            ->assertJson([
                'status' => 'error',
                'message' => 'Santri Ahmad Fadil tidak aktif.',
            ]);

        $this->assertDatabaseCount('absensi_santris', 0);
    }

    // ---------------------------------------------------------
    // 13. Halaman scan: pustaka lokal, kotak scan jadi pemicu kamera
    // ---------------------------------------------------------

    public function test_halaman_scan_memuat_library_lokal_dan_pemicu_kamera(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);

        $this->actingAs($guru)
            ->get($this->url($jadwal, $pertemuan))
            ->assertOk()
            ->assertSee('/vendor/qr-scanner/qr-scanner.legacy.min.js', false)
            ->assertSee('id="btn-start"', false)
            ->assertSee('role="button"', false)
            ->assertSee('tabindex="0"', false)
            ->assertSee('aria-label="Mulai kamera untuk memindai QR Code santri"', false)
            ->assertDontSee('Mulai Kamera')
            ->assertSee('btn-stop d-none', false)
            ->assertSee('Hentikan Kamera')
            ->assertSeeInOrder(['id="camera-fallback"', 'Gunakan Absensi Manual'], false)
            ->assertSee('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual', false)
            ->assertDontSee('api.qrserver.com');
    }

    // ---------------------------------------------------------
    // 13b. Halaman pilih metode tetap menampilkan Absensi Manual
    // ---------------------------------------------------------

    public function test_halaman_pilih_metode_tetap_menampilkan_absensi_manual(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);

        $this->actingAs($guru)
            ->get('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id)
            ->assertOk()
            ->assertSee('Absensi Manual')
            ->assertSee('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual', false);
    }

    // ---------------------------------------------------------
    // 13c. Halaman scan menampilkan kamera untuk scan QR santri (tanpa QR sesi)
    // ---------------------------------------------------------

    public function test_halaman_scan_menampilkan_kamera_untuk_scan_qr_santri(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);

        $response = $this->actingAs($guru)->get($this->url($jadwal, $pertemuan));

        $response->assertOk()
            ->assertSee('class="qr-live"', false)
            ->assertDontSee('data-url="', false)
            ->assertSee('<svg', false)
            ->assertDontSee('class="qr-illustration"', false)
            ->assertSee('Arahkan kamera ke Barcode Santri', false)
            ->assertSee('id="btn-start"', false)
            ->assertSee('id="btn-stop"', false)
            ->assertSee('id="camera-fallback"', false)
            ->assertSee('Gunakan Absensi Manual', false)
            ->assertSee($manualUrl = '/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual', false);

        $this->assertNull($pertemuan->qr_token);
        $this->assertNull($pertemuan->qr_token_expires_at);
    }

    // ---------------------------------------------------------
    // 14. Halaman scan guru lain tetap ditolak
    // ---------------------------------------------------------

    public function test_halaman_scan_guru_lain_ditolak(): void
    {
        $guruLain = $this->guru('Guru Lain');
        $jadwal = $this->jadwal('Guru Scan');
        $pertemuan = $this->pertemuan($jadwal);

        $this->actingAs($guruLain)
            ->get($this->url($jadwal, $pertemuan))
            ->assertRedirect('/guru/jadwal');
    }

    // ---------------------------------------------------------
    // 15. Absensi manual tetap tersedia dan berfungsi
    // ---------------------------------------------------------

    public function test_absensi_manual_tetap_berfungsi(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);
        $santri = $this->santri();

        $this->actingAs($guru)
            ->get('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual')
            ->assertOk();

        $this->actingAs($guru)
            ->post('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual', [
                'status' => [$santri->id => 'Hadir'],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $santri->id,
            'status' => 'Hadir',
        ]);
    }
}
