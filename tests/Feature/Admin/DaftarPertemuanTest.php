<?php

namespace Tests\Feature\Admin;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Pertemuan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Batch 2 (P1-2 & P1-3): periode dan sisa pertemuan mengikuti data,
 * jumlah pertemuan tidak tertukar dengan jumlah jadwal, dan label tombol
 * sesuai aksi yang dijalankannya.
 */
class DaftarPertemuanTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'Aktif',
        ]);
    }

    private function kelas(string $nama = 'Mubtadi A'): Kelas
    {
        return Kelas::create([
            'nama_kelas' => $nama,
            'ruangan' => 'R1',
            'kapasitas' => 20,
            'status' => 'Tersedia',
        ]);
    }

    private function jadwal(string $kelas = 'Mubtadi A', string $mapel = 'Tahsin'): Jadwal
    {
        return Jadwal::create([
            'kelas' => $kelas,
            'mata_pelajaran' => $mapel,
            'guru' => 'Guru Uji',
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

    public function test_periode_dan_sisa_pertemuan_dihitung_dari_data(): void
    {
        $this->travelTo(Carbon::parse('2026-06-01 08:30:00'));

        $admin = $this->admin();
        $kelas = $this->kelas();
        $jadwal = $this->jadwal();

        $this->pertemuan($jadwal, 1, '2026-05-31');
        $this->pertemuan($jadwal, 2, '2026-06-01');
        $this->pertemuan($jadwal, 3, '2026-06-02');

        $this->actingAs($admin)
            ->get('/admin/jadwal/'.$kelas->id.'/daftar-pertemuan')
            ->assertOk()
            ->assertSee('31 Mei 2026')
            ->assertSee('2 Jun 2026')
            ->assertSeeInOrder(['Jumlah Pertemuan', '3', 'Sisa Pertemuan', '2'])
            ->assertSee('class="tab-item active" aria-current="page">Daftar Pertemuan (3)</span>', false)
            ->assertSee('Detail')
            ->assertSee('title="Rute detail pertemuan belum tersedia"', false)
            ->assertSee('disabled', false);
    }

    public function test_tombol_detail_tidak_tampil_saat_belum_ada_pertemuan(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas();

        $this->actingAs($admin)
            ->get('/admin/jadwal/'.$kelas->id.'/daftar-pertemuan')
            ->assertOk()
            ->assertDontSee('Detail')
            ->assertSeeInOrder(['Jumlah Pertemuan', '0', 'Sisa Pertemuan', '0']);
    }

    public function test_jumlah_pertemuan_di_halaman_jadwal_menghitung_pertemuan_bukan_jadwal(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas();
        $jadwalA = $this->jadwal('Mubtadi A', 'Tahsin');
        $jadwalB = $this->jadwal('Mubtadi A', 'Tafsir');

        $this->pertemuan($jadwalA, 1, '2026-06-01');
        $this->pertemuan($jadwalA, 2, '2026-06-08');
        $this->pertemuan($jadwalB, 1, '2026-06-02');

        $this->actingAs($admin)
            ->get('/admin/jadwal')
            ->assertOk()
            ->assertSee('3 Pertemuan')
            ->assertDontSee('2 Pertemuan');
    }

    public function test_tombol_generate_pada_halaman_atur_jadwal_berlabel_sesuai_aksi(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas();

        $this->actingAs($admin)
            ->get('/admin/jadwal/'.$kelas->id.'/atur')
            ->assertOk()
            ->assertSee('class="tab-item aktif"', false)
            ->assertSee('Pengaturan Jadwal')
            ->assertSee('Generate Jadwal')
            ->assertSee('Simpan Jadwal')
            ->assertSee('Fitur Simpan Jadwal terpisah belum tersedia', false)
            ->assertSee('disabled', false);
    }
}
