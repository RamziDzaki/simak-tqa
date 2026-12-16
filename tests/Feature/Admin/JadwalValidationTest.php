<?php

namespace Tests\Feature\Admin;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalValidationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'Aktif',
        ]);
    }

    private function kelas(string $nama = 'Mubtadi A', ?string $ruangan = 'R1'): Kelas
    {
        return Kelas::create([
            'nama_kelas' => $nama,
            'ruangan' => $ruangan,
            'kapasitas' => 20,
            'status' => 'Tersedia',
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

    private function guru(string $nama = 'Guru Uji', string $status = 'Aktif'): User
    {
        return User::factory()->create([
            'name' => $nama,
            'role' => 'guru',
            'status' => $status,
        ]);
    }

    private function jadwal(
        string $kelas,
        string $guru,
        string $hari = 'Senin',
        string $mulai = '08:00',
        string $selesai = '09:00',
        string $mapel = 'Tahsin'
    ): Jadwal {
        return Jadwal::create([
            'kelas' => $kelas,
            'mata_pelajaran' => $mapel,
            'guru' => $guru,
            'hari' => $hari,
            'waktu_mulai' => $mulai,
            'waktu_selesai' => $selesai,
        ]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'kelas' => 'Mubtadi A',
            'mata_pelajaran' => 'Tahsin',
            'guru' => 'Guru Uji',
            'hari' => 'Senin',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
        ], $overrides);
    }

    // ---------------------------------------------------------
    // Store: validasi keberadaan dan akun guru
    // ---------------------------------------------------------

    public function test_store_requires_existing_kelas(): void
    {
        $admin = $this->admin();
        $this->mapel();
        $this->guru();

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->post('/admin/jadwal', $this->payload(['kelas' => 'Kelas Tidak Ada']))
            ->assertSessionHasErrors('kelas');

        $this->assertDatabaseCount('jadwals', 0);
    }

    public function test_store_requires_existing_mata_pelajaran(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $this->guru();

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->post('/admin/jadwal', $this->payload(['mata_pelajaran' => 'Mapel Tidak Ada']))
            ->assertSessionHasErrors('mata_pelajaran');

        $this->assertDatabaseCount('jadwals', 0);
    }

    public function test_store_requires_existing_guru(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $this->mapel();

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->post('/admin/jadwal', $this->payload(['guru' => 'Guru Tidak Ada']))
            ->assertSessionHasErrors('guru');

        $this->assertDatabaseCount('jadwals', 0);
    }

    public function test_store_rejects_non_guru_account(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $this->mapel();
        User::factory()->create([
            'name' => 'Admin Bukan Guru',
            'role' => 'admin',
            'status' => 'Aktif',
        ]);

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->post('/admin/jadwal', $this->payload(['guru' => 'Admin Bukan Guru']))
            ->assertSessionHasErrors('guru');

        $this->assertDatabaseCount('jadwals', 0);
    }

    public function test_store_rejects_inactive_guru(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $this->mapel();
        $this->guru('Guru Nonaktif', 'Nonaktif');

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->post('/admin/jadwal', $this->payload(['guru' => 'Guru Nonaktif']))
            ->assertSessionHasErrors('guru');

        $this->assertDatabaseCount('jadwals', 0);
    }

    // ---------------------------------------------------------
    // Store: bentrok jadwal
    // ---------------------------------------------------------

    public function test_store_rejects_guru_conflict_on_partial_overlap(): void
    {
        $admin = $this->admin();
        $this->kelas('Mubtadi A', 'R1');
        $this->kelas('Mubtadi B', 'R2');
        $this->mapel();
        $this->guru('Guru Satu');
        $this->guru('Guru Dua');
        $this->jadwal('Mubtadi B', 'Guru Satu', 'Senin', '08:00', '10:00');

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->post('/admin/jadwal', $this->payload([
                'kelas' => 'Mubtadi A',
                'guru' => 'Guru Satu',
                'waktu_mulai' => '09:00',
                'waktu_selesai' => '11:00',
            ]))
            ->assertSessionHasErrors('guru');

        $this->assertDatabaseCount('jadwals', 1);
    }

    public function test_store_rejects_guru_conflict_when_candidate_starts_before_existing(): void
    {
        $admin = $this->admin();
        $this->kelas('Mubtadi A', 'R1');
        $this->kelas('Mubtadi B', 'R2');
        $this->mapel();
        $this->guru('Guru Satu');
        $this->guru('Guru Dua');
        $this->jadwal('Mubtadi B', 'Guru Satu', 'Senin', '09:00', '10:00');

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->post('/admin/jadwal', $this->payload([
                'kelas' => 'Mubtadi A',
                'guru' => 'Guru Satu',
                'waktu_mulai' => '08:00',
                'waktu_selesai' => '09:30',
            ]))
            ->assertSessionHasErrors('guru');

        $this->assertDatabaseCount('jadwals', 1);
    }

    public function test_store_rejects_kelas_conflict(): void
    {
        $admin = $this->admin();
        $this->kelas('Mubtadi A', 'R1');
        $this->mapel();
        $this->guru('Guru Satu');
        $this->guru('Guru Dua');
        $this->jadwal('Mubtadi A', 'Guru Satu', 'Senin', '08:00', '10:00');

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->post('/admin/jadwal', $this->payload([
                'kelas' => 'Mubtadi A',
                'guru' => 'Guru Dua',
                'waktu_mulai' => '09:00',
                'waktu_selesai' => '10:30',
            ]))
            ->assertSessionHasErrors('kelas');

        $this->assertDatabaseCount('jadwals', 1);
    }

    public function test_store_rejects_ruangan_conflict_from_kelas_relation(): void
    {
        $admin = $this->admin();
        $this->kelas('Mubtadi A', 'R1');
        $this->kelas('Mubtadi B', 'R1');
        $this->mapel();
        $this->guru('Guru Satu');
        $this->guru('Guru Dua');
        $this->jadwal('Mubtadi B', 'Guru Satu', 'Senin', '08:00', '10:00');

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->post('/admin/jadwal', $this->payload([
                'kelas' => 'Mubtadi A',
                'guru' => 'Guru Dua',
                'waktu_mulai' => '09:00',
                'waktu_selesai' => '10:30',
            ]))
            ->assertSessionHasErrors('waktu_mulai');

        $this->assertDatabaseCount('jadwals', 1);
    }

    public function test_store_allows_adjacent_schedule_without_overlap(): void
    {
        $admin = $this->admin();
        $this->kelas('Mubtadi A', 'R1');
        $this->mapel();
        $this->guru('Guru Uji');
        $this->jadwal('Mubtadi A', 'Guru Uji', 'Senin', '08:00', '09:00');

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->post('/admin/jadwal', $this->payload([
                'waktu_mulai' => '09:00',
                'waktu_selesai' => '10:00',
            ]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('jadwals', 2);
    }

    public function test_store_allows_same_time_on_different_day(): void
    {
        $admin = $this->admin();
        $this->kelas('Mubtadi A', 'R1');
        $this->mapel();
        $this->guru('Guru Uji');
        $this->jadwal('Mubtadi A', 'Guru Uji', 'Senin', '08:00', '09:00');

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->post('/admin/jadwal', $this->payload([
                'hari' => 'Selasa',
            ]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('jadwals', 2);
    }

    public function test_store_rejects_end_time_before_start_time(): void
    {
        $admin = $this->admin();
        $this->kelas();
        $this->mapel();
        $this->guru();

        $this->actingAs($admin)
            ->from('/admin/jadwal')
            ->post('/admin/jadwal', $this->payload([
                'waktu_mulai' => '09:00',
                'waktu_selesai' => '08:00',
            ]))
            ->assertSessionHasErrors('waktu_selesai');

        $this->assertDatabaseCount('jadwals', 0);
    }

    // ---------------------------------------------------------
    // Update: validasi dan bentrok
    // ---------------------------------------------------------

    public function test_update_requires_existing_kelas(): void
    {
        $admin = $this->admin();
        $this->kelas('Mubtadi A', 'R1');
        $this->mapel();
        $this->guru('Guru Uji');
        $jadwal = $this->jadwal('Mubtadi A', 'Guru Uji');

        $this->actingAs($admin)
            ->from('/admin/jadwal/1/atur')
            ->put('/admin/jadwal/'.$jadwal->id, $this->payload([
                'kelas' => 'Kelas Tidak Ada',
            ]))
            ->assertSessionHasErrors('kelas');

        $this->assertDatabaseHas('jadwals', ['id' => $jadwal->id, 'kelas' => 'Mubtadi A']);
    }

    public function test_update_requires_existing_mata_pelajaran(): void
    {
        $admin = $this->admin();
        $this->kelas('Mubtadi A', 'R1');
        $this->mapel();
        $this->guru('Guru Uji');
        $jadwal = $this->jadwal('Mubtadi A', 'Guru Uji');

        $this->actingAs($admin)
            ->from('/admin/jadwal/1/atur')
            ->put('/admin/jadwal/'.$jadwal->id, $this->payload([
                'mata_pelajaran' => 'Mapel Tidak Ada',
            ]))
            ->assertSessionHasErrors('mata_pelajaran');

        $this->assertDatabaseHas('jadwals', ['id' => $jadwal->id, 'mata_pelajaran' => 'Tahsin']);
    }

    public function test_update_rejects_inactive_guru(): void
    {
        $admin = $this->admin();
        $this->kelas('Mubtadi A', 'R1');
        $this->mapel();
        $this->guru('Guru Uji');
        $this->guru('Guru Nonaktif', 'Nonaktif');
        $jadwal = $this->jadwal('Mubtadi A', 'Guru Uji');

        $this->actingAs($admin)
            ->from('/admin/jadwal/1/atur')
            ->put('/admin/jadwal/'.$jadwal->id, $this->payload([
                'guru' => 'Guru Nonaktif',
            ]))
            ->assertSessionHasErrors('guru');

        $this->assertDatabaseHas('jadwals', ['id' => $jadwal->id, 'guru' => 'Guru Uji']);
    }

    public function test_update_ignores_the_schedule_being_edited(): void
    {
        $admin = $this->admin();
        $this->kelas('Mubtadi A', 'R1');
        $this->mapel();
        $this->guru('Guru Uji');
        $jadwal = $this->jadwal('Mubtadi A', 'Guru Uji', 'Senin', '08:00', '09:00');

        $this->actingAs($admin)
            ->from('/admin/jadwal/1/atur')
            ->put('/admin/jadwal/'.$jadwal->id, $this->payload())
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/jadwal/1/atur');

        $this->assertDatabaseHas('jadwals', [
            'id' => $jadwal->id,
            'kelas' => 'Mubtadi A',
            'guru' => 'Guru Uji',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
        ]);
    }

    public function test_update_rejects_guru_conflict_with_another_schedule(): void
    {
        $admin = $this->admin();
        $this->kelas('Mubtadi A', 'R1');
        $this->kelas('Mubtadi B', 'R2');
        $this->mapel();
        $this->guru('Guru Uji');
        $this->jadwal('Mubtadi A', 'Guru Uji', 'Senin', '08:00', '09:00');
        $jadwalB = $this->jadwal('Mubtadi B', 'Guru Uji', 'Senin', '10:00', '11:00');

        $this->actingAs($admin)
            ->from('/admin/jadwal/2/atur')
            ->put('/admin/jadwal/'.$jadwalB->id, $this->payload([
                'kelas' => 'Mubtadi B',
                'guru' => 'Guru Uji',
                'waktu_mulai' => '08:30',
                'waktu_selesai' => '09:30',
            ]))
            ->assertSessionHasErrors('guru');

        $this->assertDatabaseHas('jadwals', [
            'id' => $jadwalB->id,
            'waktu_mulai' => '10:00',
            'waktu_selesai' => '11:00',
        ]);
    }

    public function test_update_rejects_kelas_conflict_with_another_schedule(): void
    {
        $admin = $this->admin();
        $this->kelas('Mubtadi A', 'R1');
        $this->mapel();
        $this->guru('Guru Satu');
        $this->guru('Guru Dua');
        $this->jadwal('Mubtadi A', 'Guru Satu', 'Senin', '08:00', '09:00');
        $jadwalB = $this->jadwal('Mubtadi A', 'Guru Dua', 'Senin', '10:00', '11:00');

        $this->actingAs($admin)
            ->from('/admin/jadwal/1/atur')
            ->put('/admin/jadwal/'.$jadwalB->id, $this->payload([
                'kelas' => 'Mubtadi A',
                'guru' => 'Guru Dua',
                'waktu_mulai' => '08:30',
                'waktu_selesai' => '09:30',
            ]))
            ->assertSessionHasErrors('kelas');

        $this->assertDatabaseHas('jadwals', [
            'id' => $jadwalB->id,
            'waktu_mulai' => '10:00',
            'waktu_selesai' => '11:00',
        ]);
    }

    public function test_update_rejects_ruangan_conflict_with_another_schedule(): void
    {
        $admin = $this->admin();
        $this->kelas('Mubtadi A', 'R1');
        $this->kelas('Mubtadi B', 'R1');
        $this->mapel();
        $this->guru('Guru Satu');
        $this->guru('Guru Dua');
        $this->jadwal('Mubtadi A', 'Guru Satu', 'Senin', '08:00', '09:00');
        $jadwalB = $this->jadwal('Mubtadi B', 'Guru Dua', 'Senin', '10:00', '11:00');

        $this->actingAs($admin)
            ->from('/admin/jadwal/2/atur')
            ->put('/admin/jadwal/'.$jadwalB->id, $this->payload([
                'kelas' => 'Mubtadi B',
                'guru' => 'Guru Dua',
                'waktu_mulai' => '08:30',
                'waktu_selesai' => '09:30',
            ]))
            ->assertSessionHasErrors('waktu_mulai');

        $this->assertDatabaseHas('jadwals', [
            'id' => $jadwalB->id,
            'waktu_mulai' => '10:00',
            'waktu_selesai' => '11:00',
        ]);
    }

    public function test_update_rejects_changing_kelas(): void
    {
        $admin = $this->admin();
        $this->kelas('Mubtadi A', 'R1');
        $this->kelas('Mubtadi B', 'R2');
        $this->mapel();
        $this->guru('Guru Uji');
        $jadwal = $this->jadwal('Mubtadi A', 'Guru Uji', 'Senin', '10:00', '11:00');

        $this->actingAs($admin)
            ->from('/admin/jadwal/1/atur')
            ->put('/admin/jadwal/'.$jadwal->id, $this->payload([
                'kelas' => 'Mubtadi B',
                'waktu_mulai' => '10:00',
                'waktu_selesai' => '11:00',
            ]))
            ->assertSessionHasErrors('kelas');

        $this->assertDatabaseHas('jadwals', [
            'id' => $jadwal->id,
            'kelas' => 'Mubtadi A',
        ]);
    }
}
