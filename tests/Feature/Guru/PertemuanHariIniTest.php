<?php

namespace Tests\Feature\Guru;

use App\Models\AbsensiGuru;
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

    public function test_tombol_mulai_pertemuan_tampil_jika_jadwal_hari_ini_belum_punya_pertemuan(): void
    {
        $this->travelTo(Carbon::parse('2026-06-01 08:30:00'));

        $guru = $this->guru();
        $this->kelas();
        $jadwal = $this->jadwal();

        $this->pertemuan($jadwal, 1, '2026-06-02');

        $this->actingAs($guru)
            ->get('/guru/jadwal/'.$jadwal->id.'/pertemuan')
            ->assertOk()
            ->assertSee('Pertemuan 2/2')
            ->assertSee('Sedang Berlangsung')
            ->assertSee('data-absensi-hari-ini="mulai"', false)
            ->assertSee('Mulai Pertemuan Hari Ini')
            ->assertDontSee('data-absensi-hari-ini="aktif"', false)
            ->assertDontSee('data-absensi-hari-ini="kosong"', false);
    }

    public function test_tombol_lakukan_absensi_nonaktif_jika_bukan_hari_jadwal(): void
    {
        $this->travelTo(Carbon::parse('2026-06-02 08:30:00'));

        $guru = $this->guru();
        $this->kelas();
        $jadwal = $this->jadwal();

        $this->pertemuan($jadwal, 1, '2026-06-01');

        $this->actingAs($guru)
            ->get('/guru/jadwal/'.$jadwal->id.'/pertemuan')
            ->assertOk()
            ->assertSee('data-absensi-hari-ini="kosong"', false)
            ->assertSee('Tidak ada pertemuan hari ini.')
            ->assertDontSee('data-absensi-hari-ini="aktif"', false)
            ->assertDontSee('data-absensi-hari-ini="mulai"', false);
    }

    public function test_mulai_pertemuan_hari_ini_membuat_pertemuan_dan_mengarahkan_ke_absensi(): void
    {
        $this->travelTo(Carbon::parse('2026-06-01 08:30:00'));

        $guru = $this->guru();
        $this->kelas();
        $jadwal = $this->jadwal();

        $this->pertemuan($jadwal, 1, '2026-06-02');

        $response = $this->actingAs($guru)
            ->post('/guru/jadwal/'.$jadwal->id.'/pertemuan/mulai');

        $pertemuanHariIni = Pertemuan::where('jadwal_id', $jadwal->id)
            ->whereDate('tanggal', '2026-06-01')
            ->firstOrFail();

        $response->assertRedirect('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuanHariIni->id);
        $this->assertSame(2, $pertemuanHariIni->pertemuan_ke);
        $response->assertSessionHas('success');

        $this->actingAs($guru)
            ->get('/guru/jadwal/'.$jadwal->id.'/pertemuan')
            ->assertOk()
            ->assertSee('data-absensi-hari-ini="aktif"', false)
            ->assertSee('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuanHariIni->id, false);
    }

    public function test_mulai_pertemuan_hari_ini_tidak_menduplikasi_pertemuan_yang_sudah_ada(): void
    {
        $this->travelTo(Carbon::parse('2026-06-01 08:30:00'));

        $guru = $this->guru();
        $this->kelas();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal, 1, '2026-06-01');

        $this->actingAs($guru)
            ->post('/guru/jadwal/'.$jadwal->id.'/pertemuan/mulai')
            ->assertRedirect('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id);

        $this->assertSame(1, Pertemuan::where('jadwal_id', $jadwal->id)->count());
    }

    public function test_mulai_pertemuan_hari_ini_ditolak_di_luar_hari_jadwal(): void
    {
        $this->travelTo(Carbon::parse('2026-06-02 08:30:00'));

        $guru = $this->guru();
        $this->kelas();
        $jadwal = $this->jadwal();

        $this->actingAs($guru)
            ->post('/guru/jadwal/'.$jadwal->id.'/pertemuan/mulai')
            ->assertRedirect('/guru/jadwal/'.$jadwal->id.'/pertemuan')
            ->assertSessionHas('error');

        $this->assertSame(0, Pertemuan::where('jadwal_id', $jadwal->id)->count());
    }

    public function test_guru_lain_tidak_bisa_memulai_pertemuan_jadwal_orang_lain(): void
    {
        $this->travelTo(Carbon::parse('2026-06-01 08:30:00'));

        $this->guru('Guru A');
        $guruLain = $this->guru('Guru B');
        $this->kelas();
        $jadwal = $this->jadwal();

        $this->actingAs($guruLain)
            ->post('/guru/jadwal/'.$jadwal->id.'/pertemuan/mulai')
            ->assertForbidden();

        $this->assertSame(0, Pertemuan::where('jadwal_id', $jadwal->id)->count());
    }

    public function test_detail_absensi_guru_menawarkan_mulai_pertemuan_hari_ini(): void
    {
        $this->travelTo(Carbon::parse('2026-06-01 08:30:00'));

        $guru = $this->guru();
        $this->kelas();
        $jadwal = $this->jadwal();
        $this->pertemuan($jadwal, 1, '2026-05-25');

        $this->actingAs($guru)
            ->get('/guru/absensi/'.$jadwal->id.'/detail')
            ->assertOk()
            ->assertSee('Belum ada pertemuan untuk hari ini')
            ->assertSee('data-mulai-pertemuan="aktif"', false)
            ->assertSee('1 Jun 2026')
            ->assertSee('Sedang Berlangsung');
    }

    public function test_detail_absensi_guru_menampilkan_status_hadir_per_pertemuan(): void
    {
        $this->travelTo(Carbon::parse('2026-06-01 08:30:00'));

        $guru = $this->guru();
        $this->kelas();
        $jadwal = $this->jadwal();
        $this->pertemuan($jadwal, 1, '2026-05-25');

        AbsensiGuru::create([
            'user_id' => $guru->id,
            'jadwal_id' => $jadwal->id,
            'tanggal' => '2026-05-25',
            'status' => 'Hadir',
        ]);

        $this->actingAs($guru)
            ->get('/guru/absensi/'.$jadwal->id.'/detail')
            ->assertOk()
            ->assertSee('Hadir')
            ->assertDontSee('Tidak Hadir');
    }

    public function test_detail_absensi_guru_menandai_pertemuan_lewat_tanpa_absensi_tidak_hadir(): void
    {
        $this->travelTo(Carbon::parse('2026-06-01 08:30:00'));

        $guru = $this->guru();
        $this->kelas();
        $jadwal = $this->jadwal();
        $this->pertemuan($jadwal, 1, '2026-05-25');

        $this->actingAs($guru)
            ->get('/guru/absensi/'.$jadwal->id.'/detail')
            ->assertOk()
            ->assertSee('Tidak Hadir');
    }

    public function test_absensi_guru_tidak_menandai_jadwal_hari_lain_sedang_berlangsung(): void
    {
        $this->travelTo(Carbon::parse('2026-06-01 08:30:00'));

        $guru = $this->guru();
        $this->kelas();
        $jadwalRabu = Jadwal::create([
            'kelas' => 'Mubtadi A',
            'mata_pelajaran' => 'Tahsin',
            'guru' => 'Guru A',
            'hari' => 'Rabu',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
        ]);

        $this->actingAs($guru)
            ->get('/guru/absensi')
            ->assertOk()
            ->assertSee('Belum Dimulai')
            ->assertSee('Rabu, 3 Jun 2026')
            ->assertDontSee('Rabu, 1 Jun 2026')
            ->assertDontSee('Bukan Hari Ini')
            ->assertDontSee('Sedang Berlangsung');

        $this->actingAs($guru)
            ->get('/guru/absensi/'.$jadwalRabu->id.'/detail')
            ->assertOk()
            ->assertSee('Belum Dimulai')
            ->assertDontSee('Bukan Hari Ini')
            ->assertDontSee('Sedang Berlangsung');
    }
}
