<?php

namespace Tests\Feature\Admin;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Pertemuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Fase 2D-6 Tahap 1: generatePertemuan dibungkus DB::transaction.
 * Kegagalan di tengah loop tidak boleh menyisakan baris pertemuan parsial.
 */
class GeneratePertemuanTransactionTest extends TestCase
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

    private function jadwal(string $kelas, string $hari): Jadwal
    {
        return Jadwal::create([
            'kelas' => $kelas,
            'mata_pelajaran' => 'Tahsin',
            'guru' => 'Guru Uji',
            'hari' => $hari,
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
        ]);
    }

    private function payload(string $mulai, string $selesai, int $jumlah): array
    {
        return [
            'tgl_mulai' => $mulai,
            'tgl_selesai' => $selesai,
            'jumlah_pertemuan' => $jumlah,
        ];
    }

    // ---------------------------------------------------------
    // a. Generate berhasil
    // ---------------------------------------------------------

    public function test_generate_berhasil_menyimpan_semua_pertemuan(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas();
        $this->jadwal($kelas->nama_kelas, 'Senin');

        // Senin: 5, 12, 19 Januari 2026 → 3 pertemuan.
        $this->actingAs($admin)
            ->post('/admin/jadwal/'.$kelas->id.'/generate-pertemuan', $this->payload(
                '2026-01-05',
                '2026-01-19',
                3
            ))
            ->assertRedirect('/admin/jadwal/'.$kelas->id.'/daftar-pertemuan')
            ->assertSessionHas('success');

        $this->assertDatabaseCount('pertemuans', 3);
        $this->assertDatabaseHas('pertemuans', ['pertemuan_ke' => 1, 'tanggal' => '2026-01-05']);
        $this->assertDatabaseHas('pertemuans', ['pertemuan_ke' => 2, 'tanggal' => '2026-01-12']);
        $this->assertDatabaseHas('pertemuans', ['pertemuan_ke' => 3, 'tanggal' => '2026-01-19']);
    }

    // ---------------------------------------------------------
    // b. Generate gagal di tengah → rollback total
    // ---------------------------------------------------------

    public function test_generate_gagal_di_tengah_tidak_menyisakan_baris_parsial(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas();
        // Jadwal Senin diproses lebih dulu dan berhasil (5 & 12 Januari),
        // lalu jadwal Minggu gagal (hanya 11 Januari, butuh 2).
        $this->jadwal($kelas->nama_kelas, 'Senin');
        $this->jadwal($kelas->nama_kelas, 'Minggu');

        $this->actingAs($admin)
            ->from('/admin/jadwal/'.$kelas->id.'/daftar-pertemuan')
            ->post('/admin/jadwal/'.$kelas->id.'/generate-pertemuan', $this->payload(
                '2026-01-05',
                '2026-01-12',
                2
            ))
            ->assertRedirect('/admin/jadwal/'.$kelas->id.'/daftar-pertemuan')
            ->assertSessionHas('error');

        // Tidak ada baris dari jadwal Senin yang tertinggal.
        $this->assertDatabaseCount('pertemuans', 0);
    }

    public function test_generate_gagal_memulihkan_baris_yang_sudah_ada(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas();
        $senin = $this->jadwal($kelas->nama_kelas, 'Senin');
        $this->jadwal($kelas->nama_kelas, 'Minggu');

        $lama = Pertemuan::create([
            'jadwal_id' => $senin->id,
            'pertemuan_ke' => 1,
            'tanggal' => '2025-12-01',
        ]);

        $this->actingAs($admin)
            ->from('/admin/jadwal/'.$kelas->id.'/daftar-pertemuan')
            ->post('/admin/jadwal/'.$kelas->id.'/generate-pertemuan', $this->payload(
                '2026-01-05',
                '2026-01-12',
                2
            ))
            ->assertSessionHas('error');

        // Baris lama kembali ke tanggal semula; baris baru dibatalkan.
        $this->assertDatabaseCount('pertemuans', 1);
        $this->assertDatabaseHas('pertemuans', [
            'id' => $lama->id,
            'pertemuan_ke' => 1,
            'tanggal' => '2025-12-01',
        ]);
    }
}
