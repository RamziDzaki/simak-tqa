<?php

namespace Tests\Feature\Admin;

use App\Models\AbsensiGuru;
use App\Models\AbsensiSantri;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Pertemuan;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Batch P0-1/P0-2: riwayat absensi dan nilai tidak boleh hilang karena
 * penghapusan atau perubahan jadwal/santri.
 */
class DataRetentionTest extends TestCase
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
            'ruangan' => null,
            'kapasitas' => 20,
            'status' => 'Tersedia',
        ]);
    }

    private function santri(string $kelas = 'Mubtadi A', string $nama = 'Santri Uji'): Santri
    {
        return Santri::create([
            'nama' => $nama,
            'kelas' => $kelas,
            'status' => 'Aktif',
        ]);
    }

    private function mapel(string $nama = 'Tahsin'): MataPelajaran
    {
        return MataPelajaran::create([
            'nama' => $nama,
            'deskripsi' => null,
            'status' => 'Aktif',
        ]);
    }

    private function guru(string $nama = 'Guru Uji'): User
    {
        return User::factory()->create([
            'name' => $nama,
            'role' => 'guru',
            'status' => 'Aktif',
        ]);
    }

    private function jadwal(string $kelas = 'Mubtadi A', string $guru = 'Guru Uji'): Jadwal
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

    private function pertemuan(Jadwal $jadwal, int $ke = 1, ?string $subMateri = null): Pertemuan
    {
        return Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'pertemuan_ke' => $ke,
            'tanggal' => '2026-01-05',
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

    private function nilai(Santri $santri, Jadwal $jadwal): Nilai
    {
        return Nilai::create([
            'santri_id' => $santri->id,
            'jadwal_id' => $jadwal->id,
            'nilai' => 80,
        ]);
    }

    private function absensiGuru(User $guru, Jadwal $jadwal): AbsensiGuru
    {
        return AbsensiGuru::create([
            'user_id' => $guru->id,
            'jadwal_id' => $jadwal->id,
            'tanggal' => '2026-01-05',
            'status' => 'Hadir',
        ]);
    }

    private function payloadJadwal(Jadwal $jadwal, array $overrides = []): array
    {
        return array_merge([
            'kelas' => $jadwal->kelas,
            'mata_pelajaran' => $jadwal->mata_pelajaran,
            'guru' => $jadwal->guru,
            'hari' => $jadwal->hari,
            'waktu_mulai' => $jadwal->waktu_mulai,
            'waktu_selesai' => $jadwal->waktu_selesai,
        ], $overrides);
    }

    // ---------------------------------------------------------
    // Hapus santri
    // ---------------------------------------------------------

    public function test_santri_dengan_absensi_tidak_bisa_dihapus(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $santri = $this->santri();
        $jadwal = $this->jadwal();
        $this->absensiSantri($santri, $this->pertemuan($jadwal));

        $this->actingAs($admin)
            ->from('/admin/user?tab=santri')
            ->delete('/admin/user/'.$santri->id.'?tab=santri')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('santris', ['id' => $santri->id]);
        $this->assertDatabaseCount('absensi_santris', 1);
    }

    public function test_santri_dengan_nilai_tidak_bisa_dihapus(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $santri = $this->santri();
        $jadwal = $this->jadwal();
        $this->nilai($santri, $jadwal);

        $this->actingAs($admin)
            ->from('/admin/user?tab=santri')
            ->delete('/admin/user/'.$santri->id.'?tab=santri')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('santris', ['id' => $santri->id]);
        $this->assertDatabaseCount('nilais', 1);
    }

    public function test_santri_tanpa_riwayat_bisa_dihapus(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $santri = $this->santri();

        $this->actingAs($admin)
            ->delete('/admin/user/'.$santri->id.'?tab=santri')
            ->assertRedirect('/admin/user?tab=santri');

        $this->assertDatabaseMissing('santris', ['id' => $santri->id]);
    }

    // ---------------------------------------------------------
    // Hapus jadwal
    // ---------------------------------------------------------

    public function test_jadwal_dengan_absensi_santri_tidak_bisa_dihapus(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $santri = $this->santri();
        $jadwal = $this->jadwal();
        $pertemuan = $this->pertemuan($jadwal);
        $this->absensiSantri($santri, $pertemuan);

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->delete('/admin/jadwal/'.$jadwal->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('jadwals', ['id' => $jadwal->id]);
        $this->assertDatabaseHas('pertemuans', ['id' => $pertemuan->id]);
        $this->assertDatabaseCount('absensi_santris', 1);
    }

    public function test_jadwal_dengan_nilai_tidak_bisa_dihapus(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $santri = $this->santri();
        $jadwal = $this->jadwal();
        $this->nilai($santri, $jadwal);

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->delete('/admin/jadwal/'.$jadwal->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('jadwals', ['id' => $jadwal->id]);
        $this->assertDatabaseCount('nilais', 1);
    }

    public function test_jadwal_dengan_absensi_guru_tidak_bisa_dihapus(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $this->absensiGuru($guru, $jadwal);

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->delete('/admin/jadwal/'.$jadwal->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('jadwals', ['id' => $jadwal->id]);
        $this->assertDatabaseCount('absensi_gurus', 1);
    }

    public function test_jadwal_dengan_subbab_tidak_bisa_dihapus(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $jadwal = $this->jadwal();
        $this->pertemuan($jadwal, 1, 'Materi yang sudah diisi');

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->delete('/admin/jadwal/'.$jadwal->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('jadwals', ['id' => $jadwal->id]);
        $this->assertDatabaseHas('pertemuans', [
            'jadwal_id' => $jadwal->id,
            'sub_materi' => 'Materi yang sudah diisi',
        ]);
    }

    public function test_jadwal_tanpa_riwayat_bisa_dihapus(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $jadwal = $this->jadwal();

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->delete('/admin/jadwal/'.$jadwal->id)
            ->assertRedirect('/admin/jadwal');

        $this->assertDatabaseMissing('jadwals', ['id' => $jadwal->id]);
    }

    public function test_guru_dengan_absensi_guru_tidak_bisa_dihapus(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $guru = $this->guru();

        // Jadwal sengaja bukan milik guru ini agar guard absensi guru yang diuji,
        // bukan guard "guru masih punya jadwal".
        $jadwal = $this->jadwal('Mubtadi A', 'Guru Lain');
        $this->absensiGuru($guru, $jadwal);

        $this->actingAs($admin)
            ->from('/admin/user?tab=guru')
            ->delete('/admin/user/'.$guru->id.'?tab=guru')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $guru->id]);
        $this->assertDatabaseCount('absensi_gurus', 1);
    }

    // ---------------------------------------------------------
    // Ubah jadwal yang sudah punya riwayat
    // ---------------------------------------------------------

    public function test_jadwal_dengan_riwayat_tidak_bisa_ubah_hari(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $this->mapel();
        $this->guru();
        $santri = $this->santri();
        $jadwal = $this->jadwal();
        $this->nilai($santri, $jadwal);

        $this->actingAs($admin)
            ->from('/admin/jadwal/1/atur')
            ->put('/admin/jadwal/'.$jadwal->id, $this->payloadJadwal($jadwal, [
                'hari' => 'Selasa',
            ]))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('jadwals', [
            'id' => $jadwal->id,
            'hari' => 'Senin',
        ]);
    }

    public function test_jadwal_dengan_riwayat_tidak_bisa_ubah_mata_pelajaran(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $this->mapel('Tahsin');
        $this->mapel('Tafsir');
        $this->guru();
        $santri = $this->santri();
        $jadwal = $this->jadwal();
        $this->nilai($santri, $jadwal);

        $this->actingAs($admin)
            ->from('/admin/jadwal/1/atur')
            ->put('/admin/jadwal/'.$jadwal->id, $this->payloadJadwal($jadwal, [
                'mata_pelajaran' => 'Tafsir',
            ]))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('jadwals', [
            'id' => $jadwal->id,
            'mata_pelajaran' => 'Tahsin',
        ]);
    }

    public function test_jadwal_dengan_riwayat_tidak_bisa_ubah_guru(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $this->mapel();
        $this->guru('Guru Uji');
        $this->guru('Guru Dua');
        $santri = $this->santri();
        $jadwal = $this->jadwal();
        $this->nilai($santri, $jadwal);

        $this->actingAs($admin)
            ->from('/admin/jadwal/1/atur')
            ->put('/admin/jadwal/'.$jadwal->id, $this->payloadJadwal($jadwal, [
                'guru' => 'Guru Dua',
            ]))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('jadwals', [
            'id' => $jadwal->id,
            'guru' => 'Guru Uji',
        ]);
    }

    public function test_jadwal_dengan_absensi_guru_tidak_bisa_ubah_hari(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $this->mapel();
        $guru = $this->guru();
        $jadwal = $this->jadwal();
        $this->absensiGuru($guru, $jadwal);

        $this->actingAs($admin)
            ->from('/admin/jadwal/1/atur')
            ->put('/admin/jadwal/'.$jadwal->id, $this->payloadJadwal($jadwal, [
                'hari' => 'Selasa',
            ]))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('jadwals', [
            'id' => $jadwal->id,
            'hari' => 'Senin',
        ]);
    }

    public function test_jadwal_dengan_riwayat_masih_bisa_ubah_waktu(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $this->mapel();
        $this->guru();
        $santri = $this->santri();
        $jadwal = $this->jadwal();
        $this->nilai($santri, $jadwal);

        $this->actingAs($admin)
            ->from('/admin/jadwal/1/atur')
            ->put('/admin/jadwal/'.$jadwal->id, $this->payloadJadwal($jadwal, [
                'waktu_mulai' => '09:00',
                'waktu_selesai' => '10:00',
            ]))
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/jadwal/1/atur');

        $this->assertDatabaseHas('jadwals', [
            'id' => $jadwal->id,
            'hari' => 'Senin',
            'waktu_mulai' => '09:00',
            'waktu_selesai' => '10:00',
        ]);
    }

    public function test_jadwal_tanpa_riwayat_bisa_ubah_hari(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $this->mapel();
        $this->guru();
        $jadwal = $this->jadwal();

        $this->actingAs($admin)
            ->from('/admin/jadwal/1/atur')
            ->put('/admin/jadwal/'.$jadwal->id, $this->payloadJadwal($jadwal, [
                'hari' => 'Selasa',
            ]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('jadwals', [
            'id' => $jadwal->id,
            'hari' => 'Selasa',
        ]);
    }

    public function test_pesan_tolak_hapus_jadwal_tidak_menyuruh_menghapus_data_terkait(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $santri = $this->santri();
        $jadwal = $this->jadwal();
        $this->nilai($santri, $jadwal);

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->delete('/admin/jadwal/'.$jadwal->id)
            ->assertSessionHas('error', function (string $message) {
                $pesan = strtolower($message);

                return ! str_contains($pesan, 'hapus data terkait')
                    && str_contains($pesan, 'dipertahankan');
            });
    }
}
