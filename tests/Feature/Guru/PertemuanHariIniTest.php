<?php

namespace Tests\Feature\Guru;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Pertemuan;
use App\Models\Santri;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Batch 2 (P1-4 & P1-6): status pertemuan dihitung dari tanggal dan jam,
 * ruangan/jumlah santri memakai data asli, dan tombol "Lakukan Absensi"
 * membuka pertemuan hari ini atau nonaktif bila tidak ada.
 */
class PertemuanHariIniTest extends TestCase
{
    use RefreshDatabase;

    private function guru(string $name = 'Guru A'): User
    {
        return User::factory()->create([
            'name' => $name,
            'role' => 'guru',
            'status' => 'Aktif',
        ]);
    }

    private function kelas(string $nama = 'Mubtadi A', ?string $ruangan = 'R2'): Kelas
    {
        return Kelas::create([
            'nama_kelas' => $nama,
            'ruangan' => $ruangan,
            'kapasitas' => 20,
            'status' => 'Tersedia',
        ]);
    }

    private function jadwal(string $guru = 'Guru A', string $kelas = 'Mubtadi A'): Jadwal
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

    private function pertemuan(Jadwal $jadwal, int $ke, string $tanggal): Pertemuan
    {
        return Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'pertemuan_ke' => $ke,
            'tanggal' => $tanggal,
        ]);
    }

    private function santri(string $nama): Santri
    {
        return Santri::create([
            'nama' => $nama,
            'kelas' => 'Mubtadi A',
            'status' => 'Aktif',
        ]);
    }

    public function test_status_ruangan_dan_jumlah_santri_memakai_data_asli(): void
    {
        $this->travelTo(Carbon::parse('2026-06-01 08:30:00'));

        $guru = $this->guru();
        $this->kelas('Mubtadi A', 'R2');
        $jadwal = $this->jadwal();

        $this->santri('Santri Satu');
        $this->santri('Santri Dua');
        $this->santri('Santri Tiga');

        $this->pertemuan($jadwal, 1, '2026-05-31');
        $hariIni = $this->pertemuan($jadwal, 2, '2026-06-01');
        $this->pertemuan($jadwal, 3, '2026-06-02');

        $this->actingAs($guru)
            ->get('/guru/jadwal/'.$jadwal->id.'/pertemuan')
            ->assertOk()
            ->assertSee('Total Santri: 3')
            ->assertSee('R2')
            ->assertDontSee('R1 (Dalam Masjid)')
            ->assertDontSee('Total Santri: 20')
            ->assertSee('Sedang Berlangsung')
            ->assertSee('Selesai')
            ->assertSee('Belum Dimulai')
            ->assertSee('data-absensi-hari-ini="aktif"', false)
            ->assertSee('/guru/jadwal/'.$jadwal->id.'/absensi/'.$hariIni->id, false);
    }

    public function test_tombol_lakukan_absensi_nonaktif_jika_tidak_ada_pertemuan_hari_ini(): void
    {
        $this->travelTo(Carbon::parse('2026-06-01 08:30:00'));

        $guru = $this->guru();
        $this->kelas();
        $jadwal = $this->jadwal();

        $this->pertemuan($jadwal, 1, '2026-06-02');

        $this->actingAs($guru)
            ->get('/guru/jadwal/'.$jadwal->id.'/pertemuan')
            ->assertOk()
            ->assertSee('data-absensi-hari-ini="kosong"', false)
            ->assertSee('Tidak ada pertemuan hari ini.')
            ->assertDontSee('data-absensi-hari-ini="aktif"', false);
    }
}
