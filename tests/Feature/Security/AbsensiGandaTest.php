<?php

namespace Tests\Feature\Security;

use App\Models\AbsensiSantri;
use App\Models\Jadwal;
use App\Models\Pertemuan;
use App\Models\Santri;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Unique index (pertemuan_id, santri_id) pada absensi_santris dan
 * penanganan konflik duplikat pada jalur scan guru maupun manual.
 */
class AbsensiGandaTest extends TestCase
{
    use RefreshDatabase;

    private function url(Jadwal $jadwal, Pertemuan $pertemuan): string
    {
        return '/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/scan';
    }

    // ---------------------------------------------------------
    // 1. QR di-scan dua kali lewat endpoint guru
    // ---------------------------------------------------------

    public function test_scan_qr_dua_kali_hanya_menyimpan_satu_baris(): void
    {
        [
            'guru' => $guru,
            'jadwal' => $jadwal,
            'pertemuan' => $pertemuan,
            'santri1' => $santri1,
        ] = $this->konteks();

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => $santri1->qr_code])
            ->assertCreated();

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => $santri1->qr_code])
            ->assertOk()
            ->assertJson(['status' => 'info']);

        $this->assertDatabaseCount('absensi_santris', 1);
        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $santri1->id,
            'status' => 'Hadir',
            'keterangan' => 'Scan QR Santri',
        ]);
    }

    // ---------------------------------------------------------
    // 2. Manual lalu QR (dua jalur berurutan)
    // ---------------------------------------------------------

    public function test_manual_lalu_qr_tidak_menghasilkan_duplikat_dan_tidak_error_500(): void
    {
        [
            'guru' => $guru,
            'jadwal' => $jadwal,
            'pertemuan' => $pertemuan,
            'santri1' => $santri1,
        ] = $this->konteks();

        $this->actingAs($guru)
            ->post('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual', [
                'status' => [$santri1->id => 'Izin'],
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('absensi_santris', 1);

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => $santri1->qr_code])
            ->assertOk()
            ->assertJson([
                'status' => 'info',
                'absensi' => ['status' => 'Izin'],
            ]);

        $this->assertDatabaseCount('absensi_santris', 1);
        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $santri1->id,
            'status' => 'Izin',
            'keterangan' => 'Input Manual',
        ]);
    }

    public function test_qr_lalu_manual_tetap_menyisakan_satu_baris(): void
    {
        [
            'guru' => $guru,
            'jadwal' => $jadwal,
            'pertemuan' => $pertemuan,
            'santri1' => $santri1,
        ] = $this->konteks();

        $this->actingAs($guru)
            ->postJson($this->url($jadwal, $pertemuan), ['qr' => $santri1->qr_code])
            ->assertCreated();

        $this->actingAs($guru)
            ->post('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual', [
                'status' => [$santri1->id => 'Sakit'],
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('absensi_santris', 1);
        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $santri1->id,
            'status' => 'Sakit',
            'keterangan' => 'Input Manual',
        ]);
    }

    // ---------------------------------------------------------
    // 3. Jalur manual tetap berfungsi seperti sebelumnya
    // ---------------------------------------------------------

    public function test_absensi_manual_tetap_berfungsi_untuk_beberapa_santri(): void
    {
        [
            'guru' => $guru,
            'jadwal' => $jadwal,
            'pertemuan' => $pertemuan,
            'santri1' => $santri1,
            'santri2' => $santri2,
        ] = $this->konteks();

        $this->actingAs($guru)
            ->post('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual', [
                'status' => [
                    $santri1->id => 'Hadir',
                    $santri2->id => 'Alfa',
                ],
            ])
            ->assertRedirect('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual')
            ->assertSessionHas('success');

        $this->assertDatabaseCount('absensi_santris', 2);
        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $santri1->id,
            'status' => 'Hadir',
        ]);
        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $santri2->id,
            'status' => 'Alfa',
        ]);
    }

    // ---------------------------------------------------------
    // 4. Unique index menolak duplikat di level database
    // ---------------------------------------------------------

    public function test_unique_index_menolak_insert_duplikat(): void
    {
        [
            'pertemuan' => $pertemuan,
            'santri1' => $santri1,
        ] = $this->konteks();

        AbsensiSantri::create([
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $santri1->id,
            'status' => 'Hadir',
            'keterangan' => 'Scan QR Santri',
        ]);

        try {
            AbsensiSantri::create([
                'pertemuan_id' => $pertemuan->id,
                'santri_id' => $santri1->id,
                'status' => 'Izin',
                'keterangan' => 'Duplikat',
            ]);

            $this->fail('Insert duplikat seharusnya ditolak unique index.');
        } catch (QueryException $e) {
            // SQLSTATE 23000 (MySQL 1062 / SQLite constraint violation).
            $this->assertSame('23000', (string) $e->getCode());
        }

        $this->assertDatabaseCount('absensi_santris', 1);
        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $santri1->id,
            'status' => 'Hadir',
        ]);
    }

    // ---------------------------------------------------------
    // Helper
    // ---------------------------------------------------------

    /**
     * @return array<string, mixed>
     */
    private function konteks(): array
    {
        $guru = User::factory()->create([
            'role' => 'guru',
            'name' => 'Guru Absensi',
            'status' => 'Aktif',
        ]);

        $jadwal = Jadwal::create([
            'kelas' => 'Mubtadi A',
            'mata_pelajaran' => 'Tahsin',
            'guru' => 'Guru Absensi',
            'hari' => 'Senin',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
        ]);

        $pertemuan = Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'tanggal' => Carbon::now('Asia/Jakarta')->toDateString(),
            'pertemuan_ke' => 1,
        ]);

        $santri1 = Santri::create([
            'nama' => 'Santri Absensi Satu',
            'kelas' => 'Mubtadi A',
            'status' => 'Aktif',
            'qr_code' => 'SANTRI-00001',
        ]);
        $santri2 = Santri::create([
            'nama' => 'Santri Absensi Dua',
            'kelas' => 'Mubtadi A',
            'status' => 'Aktif',
            'qr_code' => 'SANTRI-00002',
        ]);

        return compact('guru', 'jadwal', 'pertemuan', 'santri1', 'santri2');
    }
}
