<?php

namespace Tests\Feature\Admin;

use App\Models\AbsensiSantri;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Pertemuan;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Batch P0-2: generate ulang pertemuan tidak boleh mengubah atau menghapus
 * pertemuan yang sudah memiliki absensi/subbab, dan harus menghapus
 * pertemuan berlebih yang masih kosong saat jumlah diturunkan.
 */
class GeneratePertemuanRiwayatTest extends TestCase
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

    private function jadwal(string $kelas = 'Mubtadi A', string $hari = 'Senin'): Jadwal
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

    private function santri(): Santri
    {
        return Santri::create([
            'nama' => 'Santri Uji',
            'kelas' => 'Mubtadi A',
            'status' => 'Aktif',
        ]);
    }

    private function pertemuan(
        Jadwal $jadwal,
        int $ke,
        string $tanggal,
        ?string $subMateri = null
    ): Pertemuan {
        return Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'pertemuan_ke' => $ke,
            'tanggal' => $tanggal,
            'sub_materi' => $subMateri,
        ]);
    }

    private function absensiSantri(Santri $santri, Pertemuan $pertemuan): AbsensiSantri
    {
        return AbsensiSantri::create([
            'santri_id' => $santri->id,
            'pertemuan_id' => $pertemuan->id,
            'status' => 'Hadir',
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

    private function generate(Kelas $kelas, array $payload)
    {
        return $this->post('/admin/jadwal/'.$kelas->id.'/generate-pertemuan', $payload);
    }

    public function test_generate_ulang_yang_menggeser_tanggal_pertemuan_berabsensi_ditolak(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas();
        $jadwal = $this->jadwal();
        $santri = $this->santri();
        $pertemuan = $this->pertemuan($jadwal, 1, '2026-01-05');
        $this->absensiSantri($santri, $pertemuan);

        $this->actingAs($admin)
            ->from('/admin/jadwal/'.$kelas->id.'/daftar-pertemuan')
            ->generate($kelas, $this->payload('2026-01-12', '2026-01-12', 1))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('pertemuans', 1);
        $this->assertDatabaseHas('pertemuans', [
            'id' => $pertemuan->id,
            'tanggal' => '2026-01-05',
        ]);
        $this->assertDatabaseCount('absensi_santris', 1);
    }

    public function test_generate_ulang_yang_menggeser_tanggal_pertemuan_bersubbab_ditolak(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal, 1, '2026-01-05', 'Materi lama');

        $this->actingAs($admin)
            ->from('/admin/jadwal/'.$kelas->id.'/daftar-pertemuan')
            ->generate($kelas, $this->payload('2026-01-12', '2026-01-12', 1))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('pertemuans', 1);
        $this->assertDatabaseHas('pertemuans', [
            'id' => $pertemuan->id,
            'tanggal' => '2026-01-05',
            'sub_materi' => 'Materi lama',
        ]);
    }

    public function test_generate_ulang_dengan_tanggal_sama_tidak_mengubah_pertemuan_terpakai(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas();
        $jadwal = $this->jadwal();
        $santri = $this->santri();
        $pertemuan = $this->pertemuan($jadwal, 1, '2026-01-05', 'Materi lama');
        $this->absensiSantri($santri, $pertemuan);

        $this->actingAs($admin)
            ->generate($kelas, $this->payload('2026-01-05', '2026-01-05', 1))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('pertemuans', 1);
        $this->assertDatabaseHas('pertemuans', [
            'id' => $pertemuan->id,
            'tanggal' => '2026-01-05',
            'sub_materi' => 'Materi lama',
        ]);
        $this->assertDatabaseCount('absensi_santris', 1);
    }

    public function test_menurunkan_jumlah_pertemuan_menghapus_hanya_pertemuan_berlebih_yang_kosong(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas();
        $jadwal = $this->jadwal();
        $p1 = $this->pertemuan($jadwal, 1, '2026-01-05');
        $p2 = $this->pertemuan($jadwal, 2, '2026-01-12');
        $p3 = $this->pertemuan($jadwal, 3, '2026-01-19');

        $this->actingAs($admin)
            ->generate($kelas, $this->payload('2026-01-05', '2026-01-19', 2))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('pertemuans', 2);
        $this->assertDatabaseHas('pertemuans', ['id' => $p1->id, 'tanggal' => '2026-01-05']);
        $this->assertDatabaseHas('pertemuans', ['id' => $p2->id, 'tanggal' => '2026-01-12']);
        $this->assertDatabaseMissing('pertemuans', ['id' => $p3->id]);
    }

    public function test_menurunkan_jumlah_pertemuan_ditolak_jika_pertemuan_berlebih_terpakai(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas();
        $jadwal = $this->jadwal();
        $this->pertemuan($jadwal, 1, '2026-01-05');
        $this->pertemuan($jadwal, 2, '2026-01-12');
        $p3 = $this->pertemuan($jadwal, 3, '2026-01-19', 'Materi terpakai');

        $this->actingAs($admin)
            ->from('/admin/jadwal/'.$kelas->id.'/daftar-pertemuan')
            ->generate($kelas, $this->payload('2026-01-05', '2026-01-19', 2))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('pertemuans', 3);
        $this->assertDatabaseHas('pertemuans', [
            'id' => $p3->id,
            'sub_materi' => 'Materi terpakai',
        ]);
    }

    public function test_menambah_jumlah_pertemuan_membuat_pertemuan_baru(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas();
        $jadwal = $this->jadwal();
        $p1 = $this->pertemuan($jadwal, 1, '2026-01-05');

        $this->actingAs($admin)
            ->generate($kelas, $this->payload('2026-01-05', '2026-01-19', 3))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('pertemuans', 3);
        $this->assertDatabaseHas('pertemuans', ['id' => $p1->id, 'tanggal' => '2026-01-05']);
        $this->assertDatabaseHas('pertemuans', ['pertemuan_ke' => 2, 'tanggal' => '2026-01-12']);
        $this->assertDatabaseHas('pertemuans', ['pertemuan_ke' => 3, 'tanggal' => '2026-01-19']);
    }

    public function test_mengubah_tanggal_pertemuan_kosong_diizinkan(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal, 1, '2026-01-05');

        $this->actingAs($admin)
            ->generate($kelas, $this->payload('2026-01-12', '2026-01-12', 1))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('pertemuans', 1);
        $this->assertDatabaseHas('pertemuans', [
            'id' => $pertemuan->id,
            'tanggal' => '2026-01-12',
        ]);
    }

    public function test_konflik_pada_satu_jadwal_membatalkan_seluruh_generate(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas();
        $senin = $this->jadwal($kelas->nama_kelas, 'Senin');
        $selasa = $this->jadwal($kelas->nama_kelas, 'Selasa');
        $santri = $this->santri();

        // Senin masih kosong dan akan mendapat pertemuan baru.
        $this->pertemuan($senin, 1, '2026-01-05');

        // Selasa sudah terpakai dan tanggalnya akan bergeser ke 6 Januari.
        $selasaPertemuan = $this->pertemuan($selasa, 1, '2026-01-20');
        $this->absensiSantri($santri, $selasaPertemuan);

        $this->actingAs($admin)
            ->from('/admin/jadwal/'.$kelas->id.'/daftar-pertemuan')
            ->generate($kelas, $this->payload('2026-01-05', '2026-01-19', 2))
            ->assertSessionHas('error');

        // Tidak ada pertemuan ke-2 untuk Senin yang tertinggal.
        $this->assertDatabaseCount('pertemuans', 2);
        $this->assertDatabaseMissing('pertemuans', [
            'jadwal_id' => $senin->id,
            'pertemuan_ke' => 2,
        ]);
        $this->assertDatabaseHas('pertemuans', [
            'id' => $selasaPertemuan->id,
            'tanggal' => '2026-01-20',
        ]);
    }
}
