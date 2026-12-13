<?php

namespace Tests\Feature\Guru;

use App\Models\AbsensiSantri;
use App\Models\Jadwal;
use App\Models\Pertemuan;
use App\Models\Santri;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Simpan Absensi (tandai Alfa) dan Export rekap pertemuan.
 */
class SimpanExportAbsensiTest extends TestCase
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

    private function jadwal(string $guru = 'Guru Scan', string $kelas = 'Mubtadi A'): Jadwal
    {
        return Jadwal::create([
            'kelas' => $kelas,
            'mata_pelajaran' => 'Tafsir',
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
            'pertemuan_ke' => 2,
        ]);
    }

    private function santri(
        string $nama = 'Ahmad Fadil',
        string $kelas = 'Mubtadi A',
        string $status = 'Aktif',
        string $qr = 'SANTRI-00001'
    ): Santri {
        return Santri::create([
            'nama' => $nama,
            'kelas' => $kelas,
            'status' => $status,
            'qr_code' => $qr,
        ]);
    }

    private function urlSimpan(Jadwal $jadwal, Pertemuan $pertemuan): string
    {
        return '/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/simpan';
    }

    private function urlExport(Jadwal $jadwal, Pertemuan $pertemuan): string
    {
        return '/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/export';
    }

    private function urlScan(Jadwal $jadwal, Pertemuan $pertemuan): string
    {
        return '/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/scan';
    }

    // ---------------------------------------------------------
    // 1. Santri aktif tanpa data ditandai Alfa
    // ---------------------------------------------------------

    public function test_simpan_menandai_santri_tanpa_data_sebagai_alfa(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);

        $this->santri('Ahmad Fadil', 'Mubtadi A', 'Aktif', 'SANTRI-00001');
        $this->santri('Bilal Rahman', 'Mubtadi A', 'Aktif', 'SANTRI-00002');
        $this->santri('Cahya Putra', 'Mubtadi A', 'Aktif', 'SANTRI-00003');

        $this->actingAs($guru)
            ->post($this->urlSimpan($jadwal, $pertemuan))
            ->assertRedirect($this->urlScan($jadwal, $pertemuan))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('absensi_santris', 3);
        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'status' => 'Alfa',
            'keterangan' => 'Finalisasi Absensi',
        ]);
    }

    // ---------------------------------------------------------
    // 2. Data yang sudah ada tidak ditimpa
    // ---------------------------------------------------------

    public function test_simpan_tidak_menimpa_hadir_izin_sakit_alfa(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);

        $hadir = $this->santri('Ahmad Fadil', 'Mubtadi A', 'Aktif', 'SANTRI-00001');
        $izin = $this->santri('Bilal Rahman', 'Mubtadi A', 'Aktif', 'SANTRI-00002');
        $alfa = $this->santri('Cahya Putra', 'Mubtadi A', 'Aktif', 'SANTRI-00003');
        $kosong = $this->santri('Dian Aulia', 'Mubtadi A', 'Aktif', 'SANTRI-00004');

        AbsensiSantri::create([
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $hadir->id,
            'status' => 'Hadir',
            'keterangan' => 'Scan QR Santri',
        ]);
        AbsensiSantri::create([
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $izin->id,
            'status' => 'Izin',
            'keterangan' => 'Input Manual',
        ]);
        AbsensiSantri::create([
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $alfa->id,
            'status' => 'Alfa',
            'keterangan' => 'Input Manual',
        ]);

        $this->actingAs($guru)
            ->post($this->urlSimpan($jadwal, $pertemuan))
            ->assertRedirect($this->urlScan($jadwal, $pertemuan));

        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $hadir->id,
            'status' => 'Hadir',
            'keterangan' => 'Scan QR Santri',
        ]);
        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $izin->id,
            'status' => 'Izin',
        ]);
        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $alfa->id,
            'status' => 'Alfa',
            'keterangan' => 'Input Manual',
        ]);
        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $kosong->id,
            'status' => 'Alfa',
        ]);

        $this->assertDatabaseCount('absensi_santris', 4);

        // Menekan simpan lagi tidak menambah baris baru.
        $this->actingAs($guru)
            ->post($this->urlSimpan($jadwal, $pertemuan))
            ->assertRedirect($this->urlScan($jadwal, $pertemuan));

        $this->assertDatabaseCount('absensi_santris', 4);
    }

    // ---------------------------------------------------------
    // 3. Hanya santri aktif dari kelas jadwal yang ditandai
    // ---------------------------------------------------------

    public function test_simpan_hanya_untuk_santri_aktif_di_kelas_jadwal(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal('Guru Scan', 'Mubtadi A');
        $pertemuan = $this->pertemuan($jadwal);

        $aktif = $this->santri('Ahmad Fadil', 'Mubtadi A', 'Aktif', 'SANTRI-00001');
        $nonaktif = $this->santri('Bilal Rahman', 'Mubtadi A', 'Nonaktif', 'SANTRI-00002');
        $kelasLain = $this->santri('Cahya Putra', 'Mubtadi B', 'Aktif', 'SANTRI-00003');

        $this->actingAs($guru)->post($this->urlSimpan($jadwal, $pertemuan));

        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $aktif->id,
            'status' => 'Alfa',
        ]);
        $this->assertDatabaseMissing('absensi_santris', ['santri_id' => $nonaktif->id]);
        $this->assertDatabaseMissing('absensi_santris', ['santri_id' => $kelasLain->id]);
        $this->assertDatabaseCount('absensi_santris', 1);
    }

    // ---------------------------------------------------------
    // 4. Simpan hanya pada tanggal pertemuan
    // ---------------------------------------------------------

    public function test_simpan_ditolak_jika_bukan_tanggal_pertemuan(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan(
            $jadwal,
            Carbon::now('Asia/Jakarta')->subDay()->toDateString()
        );

        $this->santri('Ahmad Fadil', 'Mubtadi A', 'Aktif', 'SANTRI-00001');

        $this->actingAs($guru)
            ->post($this->urlSimpan($jadwal, $pertemuan))
            ->assertRedirect($this->urlScan($jadwal, $pertemuan))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('absensi_santris', 0);
    }

    // ---------------------------------------------------------
    // 5. Hanya guru pemilik jadwal
    // ---------------------------------------------------------

    public function test_simpan_ditolak_untuk_guru_lain(): void
    {
        $pemilik = $this->guru('Guru Scan');
        $guruLain = $this->guru('Guru Lain');
        $jadwal = $this->jadwal('Guru Scan');
        $pertemuan = $this->pertemuan($jadwal);

        $this->santri('Ahmad Fadil', 'Mubtadi A', 'Aktif', 'SANTRI-00001');

        $this->actingAs($guruLain)
            ->post($this->urlSimpan($jadwal, $pertemuan))
            ->assertForbidden();

        $this->assertDatabaseCount('absensi_santris', 0);
    }

    // ---------------------------------------------------------
    // 6. Export menampilkan rekap lengkap
    // ---------------------------------------------------------

    public function test_export_menampilkan_rekap_pertemuan(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);

        $hadir = $this->santri('Ahmad Fadil', 'Mubtadi A', 'Aktif', 'SANTRI-00001');
        $this->santri('Bilal Rahman', 'Mubtadi A', 'Aktif', 'SANTRI-00002');

        AbsensiSantri::create([
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $hadir->id,
            'status' => 'Hadir',
            'keterangan' => 'Scan QR Santri',
        ]);

        $this->actingAs($guru)
            ->get($this->urlExport($jadwal, $pertemuan))
            ->assertOk()
            ->assertSee('TQA Darussalam')
            ->assertSee('Rekap Absensi Santri')
            ->assertSee('Mubtadi A')
            ->assertSee('Tafsir')
            ->assertSee('Guru Scan')
            ->assertSee('Ahmad Fadil')
            ->assertSee('Bilal Rahman')
            ->assertSee('Hadir')
            ->assertSee('Belum Absen')
            ->assertSee('Cetak / Simpan PDF')
            ->assertSee('badge-hadir', false);
    }

    // ---------------------------------------------------------
    // 7. Export hanya untuk guru pemilik jadwal
    // ---------------------------------------------------------

    public function test_export_ditolak_untuk_guru_lain(): void
    {
        $this->guru('Guru Scan');
        $guruLain = $this->guru('Guru Lain');
        $jadwal = $this->jadwal('Guru Scan');
        $pertemuan = $this->pertemuan($jadwal);

        $this->actingAs($guruLain)
            ->get($this->urlExport($jadwal, $pertemuan))
            ->assertForbidden();
    }

    // ---------------------------------------------------------
    // 8. Halaman scan memuat tombol baru dan tautan manual
    // ---------------------------------------------------------

    public function test_halaman_scan_memuat_tombol_simpan_dan_export(): void
    {
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);

        $this->actingAs($guru)
            ->get($this->urlScan($jadwal, $pertemuan))
            ->assertOk()
            ->assertSee('Simpan Absensi')
            ->assertSee('Export')
            ->assertSee($this->urlSimpan($jadwal, $pertemuan), false)
            ->assertSee($this->urlExport($jadwal, $pertemuan), false)
            ->assertDontSee('Mulai Kamera')
            ->assertSeeInOrder(['id="camera-fallback"', 'Gunakan Absensi Manual'], false)
            ->assertSee('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual', false)
            ->assertDontSee('btn-back-outline', false);
    }
}
