<?php

namespace Tests\Feature\Admin;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Ruangan;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MasterDataValidationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'Aktif',
        ]);
    }

    private function kelas(string $nama = 'Mubtadi A', ?string $ruangan = null): Kelas
    {
        return Kelas::create([
            'nama_kelas' => $nama,
            'ruangan' => $ruangan,
            'kapasitas' => 20,
            'status' => 'Tersedia',
        ]);
    }

    private function jadwal(string $kelas, string $mapel = 'Tahsin', string $guru = 'Guru Uji'): Jadwal
    {
        return Jadwal::create([
            'kelas' => $kelas,
            'mata_pelajaran' => $mapel,
            'guru' => $guru,
            'hari' => 'Senin',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
        ]);
    }

    // ---------------------------------------------------------
    // Kelas
    // ---------------------------------------------------------

    public function test_kelas_name_must_be_unique_on_store(): void
    {
        $this->kelas('Mubtadi A');

        $this->actingAs($this->admin())
            ->post('/admin/kelas', [
                'nama_kelas' => 'Mubtadi A',
                'ruangan' => null,
                'kapasitas' => 20,
                'status' => 'Tersedia',
            ])
            ->assertSessionHasErrors('nama_kelas');

        $this->assertDatabaseCount('kelas', 1);
    }

    public function test_kelas_name_must_be_unique_on_update(): void
    {
        $kelasA = $this->kelas('Mubtadi A');
        $this->kelas('Mubtadi B');

        $this->actingAs($this->admin())
            ->put('/admin/kelas/'.$kelasA->id, [
                'nama_kelas' => 'Mubtadi B',
                'ruangan' => null,
                'kapasitas' => 20,
                'status' => 'Tersedia',
            ])
            ->assertSessionHasErrors('nama_kelas');

        $this->assertDatabaseHas('kelas', ['id' => $kelasA->id, 'nama_kelas' => 'Mubtadi A']);
    }

    public function test_kelas_can_keep_its_own_name_on_update(): void
    {
        $kelas = $this->kelas('Mubtadi A');

        $this->actingAs($this->admin())
            ->put('/admin/kelas/'.$kelas->id, [
                'nama_kelas' => 'Mubtadi A',
                'ruangan' => null,
                'kapasitas' => 25,
                'status' => 'Tersedia',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/kelas');

        $this->assertDatabaseHas('kelas', ['id' => $kelas->id, 'kapasitas' => 25]);
    }

    public function test_kelas_update_rejects_unknown_ruangan(): void
    {
        $kelas = $this->kelas('Mubtadi A');

        $this->actingAs($this->admin())
            ->put('/admin/kelas/'.$kelas->id, [
                'nama_kelas' => 'Mubtadi A',
                'ruangan' => 'Ruangan Tidak Ada',
                'kapasitas' => 20,
                'status' => 'Tersedia',
            ])
            ->assertSessionHasErrors('ruangan');

        $this->assertDatabaseHas('kelas', ['id' => $kelas->id, 'ruangan' => null]);
    }

    public function test_kelas_update_accepts_existing_ruangan(): void
    {
        $ruangan = Ruangan::create([
            'nama_ruangan' => 'R1',
            'keterangan' => null,
            'status' => 'Tersedia',
        ]);
        $kelas = $this->kelas('Mubtadi A');

        $this->actingAs($this->admin())
            ->put('/admin/kelas/'.$kelas->id, [
                'nama_kelas' => 'Mubtadi A',
                'ruangan' => $ruangan->nama_ruangan,
                'kapasitas' => 20,
                'status' => 'Tersedia',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/kelas');

        $this->assertDatabaseHas('kelas', ['id' => $kelas->id, 'ruangan' => 'R1']);
    }

    public function test_kelas_deletion_removes_related_jadwal(): void
    {
        $kelas = $this->kelas('Mubtadi A');
        $jadwal = $this->jadwal('Mubtadi A');

        $this->actingAs($this->admin())
            ->from('/admin/kelas')
            ->delete('/admin/kelas/'.$kelas->id)
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('kelas', ['id' => $kelas->id]);
        $this->assertDatabaseMissing('jadwals', ['id' => $jadwal->id]);
    }

    public function test_kelas_deletion_clears_santri_kelas(): void
    {
        $kelas = $this->kelas('Mubtadi A');
        $santri = Santri::create([
            'nama' => 'Santri Uji',
            'kelas' => 'Mubtadi A',
            'status' => 'Aktif',
        ]);

        $this->actingAs($this->admin())
            ->from('/admin/kelas')
            ->delete('/admin/kelas/'.$kelas->id)
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('kelas', ['id' => $kelas->id]);
        $this->assertDatabaseHas('santris', ['id' => $santri->id, 'kelas' => '']);
    }

    public function test_kelas_can_be_deleted_when_unused(): void
    {
        $kelas = $this->kelas('Mubtadi A');

        $this->actingAs($this->admin())
            ->delete('/admin/kelas/'.$kelas->id)
            ->assertRedirect('/admin/kelas');

        $this->assertDatabaseMissing('kelas', ['id' => $kelas->id]);
    }

    public function test_kelas_rename_rejected_when_used_by_santri(): void
    {
        $kelas = $this->kelas('Mubtadi A');
        $this->santri('Mubtadi A');

        $this->actingAs($this->admin())
            ->from('/admin/kelas/'.$kelas->id.'/edit')
            ->put('/admin/kelas/'.$kelas->id, [
                'nama_kelas' => 'Mubtadi B',
                'ruangan' => null,
                'kapasitas' => 20,
                'status' => 'Tersedia',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kelas', ['id' => $kelas->id, 'nama_kelas' => 'Mubtadi A']);
        $this->assertDatabaseMissing('kelas', ['nama_kelas' => 'Mubtadi B']);
    }

    public function test_kelas_rename_rejected_when_used_by_jadwal(): void
    {
        $kelas = $this->kelas('Mubtadi A');
        $this->jadwal('Mubtadi A');

        $this->actingAs($this->admin())
            ->from('/admin/kelas/'.$kelas->id.'/edit')
            ->put('/admin/kelas/'.$kelas->id, [
                'nama_kelas' => 'Mubtadi B',
                'ruangan' => null,
                'kapasitas' => 20,
                'status' => 'Tersedia',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kelas', ['id' => $kelas->id, 'nama_kelas' => 'Mubtadi A']);
        $this->assertDatabaseMissing('kelas', ['nama_kelas' => 'Mubtadi B']);
    }

    public function test_kelas_non_name_update_succeeds_when_referenced(): void
    {
        $kelas = $this->kelas('Mubtadi A');
        $this->santri('Mubtadi A');
        $this->jadwal('Mubtadi A');

        $this->actingAs($this->admin())
            ->put('/admin/kelas/'.$kelas->id, [
                'nama_kelas' => 'Mubtadi A',
                'ruangan' => null,
                'kapasitas' => 30,
                'status' => 'Penuh',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/kelas');

        $this->assertDatabaseHas('kelas', [
            'id' => $kelas->id,
            'nama_kelas' => 'Mubtadi A',
            'kapasitas' => 30,
            'status' => 'Penuh',
        ]);
    }

    // ---------------------------------------------------------
    // Mata Pelajaran
    // ---------------------------------------------------------

    private function mapel(string $nama = 'Tahsin'): MataPelajaran
    {
        return MataPelajaran::create([
            'nama' => $nama,
            'deskripsi' => null,
            'status' => 'Aktif',
        ]);
    }

    public function test_mapel_name_must_be_unique_on_store(): void
    {
        $this->mapel('Tahsin');

        $this->actingAs($this->admin())
            ->post('/admin/mata-pelajaran', [
                'nama' => 'Tahsin',
                'deskripsi' => null,
                'status' => 'Aktif',
            ])
            ->assertSessionHasErrors('nama');

        $this->assertDatabaseCount('mata_pelajarans', 1);
    }

    public function test_mapel_name_must_be_unique_on_update(): void
    {
        $mapelA = $this->mapel('Tahsin');
        $this->mapel('Tafsir');

        $this->actingAs($this->admin())
            ->put('/admin/mata-pelajaran/'.$mapelA->id, [
                'nama' => 'Tafsir',
                'deskripsi' => null,
                'status' => 'Aktif',
            ])
            ->assertSessionHasErrors('nama');

        $this->assertDatabaseHas('mata_pelajarans', ['id' => $mapelA->id, 'nama' => 'Tahsin']);
    }

    public function test_mapel_can_keep_its_own_name_on_update(): void
    {
        $mapel = $this->mapel('Tahsin');

        $this->actingAs($this->admin())
            ->put('/admin/mata-pelajaran/'.$mapel->id, [
                'nama' => 'Tahsin',
                'deskripsi' => 'Deskripsi baru',
                'status' => 'Aktif',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/mata-pelajaran');

        $this->assertDatabaseHas('mata_pelajarans', ['id' => $mapel->id, 'deskripsi' => 'Deskripsi baru']);
    }

    public function test_mapel_cannot_be_deleted_when_used_by_jadwal(): void
    {
        $mapel = $this->mapel('Tahsin');
        $this->jadwal('Mubtadi A', 'Tahsin');

        $this->actingAs($this->admin())
            ->from('/admin/mata-pelajaran')
            ->delete('/admin/mata-pelajaran/'.$mapel->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('mata_pelajarans', ['id' => $mapel->id]);
    }

    public function test_mapel_cannot_be_deleted_when_used_by_guru(): void
    {
        $mapel = $this->mapel('Tahsin');
        User::factory()->create([
            'role' => 'guru',
            'status' => 'Aktif',
            'mata_pelajaran' => 'Tahsin',
        ]);

        $this->actingAs($this->admin())
            ->from('/admin/mata-pelajaran')
            ->delete('/admin/mata-pelajaran/'.$mapel->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('mata_pelajarans', ['id' => $mapel->id]);
    }

    public function test_mapel_can_be_deleted_when_unused(): void
    {
        $mapel = $this->mapel('Tahsin');

        $this->actingAs($this->admin())
            ->delete('/admin/mata-pelajaran/'.$mapel->id)
            ->assertRedirect('/admin/mata-pelajaran');

        $this->assertDatabaseMissing('mata_pelajarans', ['id' => $mapel->id]);
    }

    public function test_mapel_rename_rejected_when_used_by_jadwal(): void
    {
        $mapel = $this->mapel('Tahsin');
        $this->jadwal('Mubtadi A', 'Tahsin');

        $this->actingAs($this->admin())
            ->from('/admin/mata-pelajaran/'.$mapel->id.'/edit')
            ->put('/admin/mata-pelajaran/'.$mapel->id, [
                'nama' => 'Tafsir',
                'deskripsi' => null,
                'status' => 'Aktif',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('mata_pelajarans', ['id' => $mapel->id, 'nama' => 'Tahsin']);
        $this->assertDatabaseMissing('mata_pelajarans', ['nama' => 'Tafsir']);
    }

    public function test_mapel_rename_rejected_when_used_by_guru(): void
    {
        $mapel = $this->mapel('Tahsin');
        User::factory()->create([
            'role' => 'guru',
            'status' => 'Aktif',
            'mata_pelajaran' => 'Tahsin',
        ]);

        $this->actingAs($this->admin())
            ->from('/admin/mata-pelajaran/'.$mapel->id.'/edit')
            ->put('/admin/mata-pelajaran/'.$mapel->id, [
                'nama' => 'Tafsir',
                'deskripsi' => null,
                'status' => 'Aktif',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('mata_pelajarans', ['id' => $mapel->id, 'nama' => 'Tahsin']);
        $this->assertDatabaseMissing('mata_pelajarans', ['nama' => 'Tafsir']);
    }

    public function test_mapel_non_name_update_succeeds_when_referenced(): void
    {
        $mapel = $this->mapel('Tahsin');
        $this->jadwal('Mubtadi A', 'Tahsin');
        User::factory()->create([
            'role' => 'guru',
            'status' => 'Aktif',
            'mata_pelajaran' => 'Tahsin',
        ]);

        $this->actingAs($this->admin())
            ->put('/admin/mata-pelajaran/'.$mapel->id, [
                'nama' => 'Tahsin',
                'deskripsi' => 'Deskripsi baru',
                'status' => 'Nonaktif',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/mata-pelajaran');

        $this->assertDatabaseHas('mata_pelajarans', [
            'id' => $mapel->id,
            'nama' => 'Tahsin',
            'deskripsi' => 'Deskripsi baru',
            'status' => 'Nonaktif',
        ]);
    }

    // ---------------------------------------------------------
    // Ruangan
    // ---------------------------------------------------------

    private function ruangan(string $nama = 'R1'): Ruangan
    {
        return Ruangan::create([
            'nama_ruangan' => $nama,
            'keterangan' => null,
            'status' => 'Tersedia',
        ]);
    }

    public function test_ruangan_name_must_be_unique_on_store(): void
    {
        $this->ruangan('R1');

        $this->actingAs($this->admin())
            ->post('/admin/ruangan', [
                'nama_ruangan' => 'R1',
                'keterangan' => null,
                'status' => 'Tersedia',
            ])
            ->assertSessionHasErrors('nama_ruangan');

        $this->assertDatabaseCount('ruangans', 1);
    }

    public function test_ruangan_name_must_be_unique_on_update(): void
    {
        $ruanganA = $this->ruangan('R1');
        $this->ruangan('R2');

        $this->actingAs($this->admin())
            ->put('/admin/ruangan/'.$ruanganA->id, [
                'nama_ruangan' => 'R2',
                'keterangan' => null,
                'status' => 'Tersedia',
            ])
            ->assertSessionHasErrors('nama_ruangan');

        $this->assertDatabaseHas('ruangans', ['id' => $ruanganA->id, 'nama_ruangan' => 'R1']);
    }

    public function test_ruangan_can_keep_its_own_name_on_update(): void
    {
        $ruangan = $this->ruangan('R1');

        $this->actingAs($this->admin())
            ->put('/admin/ruangan/'.$ruangan->id, [
                'nama_ruangan' => 'R1',
                'keterangan' => 'Ruangan utama',
                'status' => 'Tersedia',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/ruangan');

        $this->assertDatabaseHas('ruangans', ['id' => $ruangan->id, 'keterangan' => 'Ruangan utama']);
    }

    public function test_ruangan_cannot_be_deleted_when_used_by_kelas(): void
    {
        $ruangan = $this->ruangan('R1');
        $this->kelas('Mubtadi A', 'R1');

        $this->actingAs($this->admin())
            ->from('/admin/ruangan')
            ->delete('/admin/ruangan/'.$ruangan->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('ruangans', ['id' => $ruangan->id]);
    }

    public function test_ruangan_can_be_deleted_when_unused(): void
    {
        $ruangan = $this->ruangan('R1');

        $this->actingAs($this->admin())
            ->delete('/admin/ruangan/'.$ruangan->id)
            ->assertRedirect('/admin/ruangan');

        $this->assertDatabaseMissing('ruangans', ['id' => $ruangan->id]);
    }

    public function test_ruangan_rename_rejected_when_used_by_kelas(): void
    {
        $ruangan = $this->ruangan('R1');
        $this->kelas('Mubtadi A', 'R1');

        $this->actingAs($this->admin())
            ->from('/admin/ruangan/'.$ruangan->id.'/edit')
            ->put('/admin/ruangan/'.$ruangan->id, [
                'nama_ruangan' => 'R2',
                'keterangan' => null,
                'status' => 'Tersedia',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('ruangans', ['id' => $ruangan->id, 'nama_ruangan' => 'R1']);
        $this->assertDatabaseMissing('ruangans', ['nama_ruangan' => 'R2']);
    }

    public function test_ruangan_non_name_update_succeeds_when_referenced(): void
    {
        $ruangan = $this->ruangan('R1');
        $this->kelas('Mubtadi A', 'R1');

        $this->actingAs($this->admin())
            ->put('/admin/ruangan/'.$ruangan->id, [
                'nama_ruangan' => 'R1',
                'keterangan' => 'Ruangan utama',
                'status' => 'Nonaktif',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/ruangan');

        $this->assertDatabaseHas('ruangans', [
            'id' => $ruangan->id,
            'nama_ruangan' => 'R1',
            'keterangan' => 'Ruangan utama',
            'status' => 'Nonaktif',
        ]);
    }

    // ---------------------------------------------------------
    // User: santri
    // ---------------------------------------------------------

    private function santri(string $kelas = 'Mubtadi A'): Santri
    {
        return Santri::create([
            'nama' => 'Santri Uji',
            'kelas' => $kelas,
            'status' => 'Aktif',
        ]);
    }

    public function test_santri_update_requires_existing_kelas(): void
    {
        $this->kelas('Mubtadi A');
        $santri = $this->santri();

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$santri->id, [
                'tab' => 'santri',
                'nama' => 'Santri Uji',
                'kelas' => 'Kelas Tidak Ada',
                'status' => 'Aktif',
            ])
            ->assertSessionHasErrors('kelas');

        $this->assertDatabaseHas('santris', ['id' => $santri->id, 'kelas' => 'Mubtadi A']);
    }

    public function test_santri_update_rejects_invalid_status(): void
    {
        $this->kelas('Mubtadi A');
        $santri = $this->santri();

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$santri->id, [
                'tab' => 'santri',
                'nama' => 'Santri Uji',
                'kelas' => 'Mubtadi A',
                'status' => 'Status Tidak Valid',
            ])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('santris', ['id' => $santri->id, 'status' => 'Aktif']);
    }

    public function test_santri_update_accepts_valid_data(): void
    {
        $this->kelas('Mubtadi A');
        $this->kelas('Mubtadi B');
        $santri = $this->santri();

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$santri->id, [
                'tab' => 'santri',
                'nama' => 'Santri Baru',
                'kelas' => 'Mubtadi B',
                'status' => 'Nonaktif',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/user?tab=santri');

        $this->assertDatabaseHas('santris', [
            'id' => $santri->id,
            'nama' => 'Santri Baru',
            'kelas' => 'Mubtadi B',
            'status' => 'Nonaktif',
        ]);
    }

    // ---------------------------------------------------------
    // Smoke test: halaman master data dapat dirender
    // ---------------------------------------------------------

    public function test_admin_can_open_master_data_pages(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas('Mubtadi A');
        $mapel = $this->mapel('Tahsin');
        $ruangan = $this->ruangan('R1');
        $santri = $this->santri();
        $guru = User::factory()->create(['role' => 'guru', 'status' => 'Aktif']);

        $this->actingAs($admin)->get('/admin/kelas')->assertOk();
        $this->actingAs($admin)->get('/admin/kelas/'.$kelas->id.'/edit')->assertOk();

        $this->actingAs($admin)->get('/admin/mata-pelajaran')->assertOk();
        $this->actingAs($admin)->get('/admin/mata-pelajaran/'.$mapel->id.'/edit')->assertOk();

        $this->actingAs($admin)->get('/admin/ruangan')->assertOk();
        $this->actingAs($admin)->get('/admin/ruangan/'.$ruangan->id.'/edit')->assertOk();

        $this->actingAs($admin)->get('/admin/user?tab=santri')->assertOk();
        $this->actingAs($admin)->get('/admin/user/'.$santri->id.'/edit?tab=santri')->assertOk();
        $this->actingAs($admin)->get('/admin/user/'.$guru->id.'/edit?tab=guru')->assertOk();
    }

    // ---------------------------------------------------------
    // User: guru
    // ---------------------------------------------------------

    public function test_guru_update_email_must_be_unique(): void
    {
        $guruA = User::factory()->create(['role' => 'guru', 'status' => 'Aktif']);
        $guruB = User::factory()->create(['role' => 'guru', 'status' => 'Aktif']);

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$guruA->id, [
                'tab' => 'guru',
                'name' => $guruA->name,
                'email' => $guruB->email,
                'status' => 'Aktif',
            ])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('users', ['id' => $guruA->id, 'email' => $guruA->email]);
    }

    public function test_guru_update_can_keep_its_own_email(): void
    {
        $guru = User::factory()->create(['role' => 'guru', 'status' => 'Aktif']);

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$guru->id, [
                'tab' => 'guru',
                'name' => 'Nama Guru Baru',
                'email' => $guru->email,
                'status' => 'Aktif',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/user?tab=guru');

        $this->assertDatabaseHas('users', [
            'id' => $guru->id,
            'name' => 'Nama Guru Baru',
            'email' => $guru->email,
        ]);
    }

    public function test_guru_update_keeps_old_password_when_password_is_empty(): void
    {
        $guru = User::factory()->create([
            'role' => 'guru',
            'status' => 'Aktif',
            'password' => Hash::make('password-lama'),
        ]);

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$guru->id, [
                'tab' => 'guru',
                'name' => $guru->name,
                'email' => $guru->email,
                'status' => 'Aktif',
                'password' => '',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/user?tab=guru');

        $this->assertTrue(Hash::check('password-lama', $guru->fresh()->password));
    }

    public function test_guru_update_keeps_fields_that_are_not_submitted(): void
    {
        $guru = User::factory()->create([
            'role' => 'guru',
            'status' => 'Aktif',
            'nip_nik' => '123456789',
            'mata_pelajaran' => 'Tahsin',
            'jenis_kelamin' => 'laki-laki',
        ]);

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$guru->id, [
                'tab' => 'guru',
                'name' => $guru->name,
                'email' => $guru->email,
                'status' => 'Nonaktif',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/user?tab=guru');

        $guru->refresh();

        $this->assertSame('123456789', $guru->nip_nik);
        $this->assertSame('Tahsin', $guru->mata_pelajaran);
        $this->assertSame('laki-laki', $guru->jenis_kelamin);
        $this->assertSame('Nonaktif', $guru->status);
    }

    public function test_guru_rename_rejected_when_used_by_jadwal(): void
    {
        $guru = User::factory()->create([
            'role' => 'guru',
            'status' => 'Aktif',
            'name' => 'Guru Uji',
        ]);
        $this->jadwal('Mubtadi A', 'Tahsin', 'Guru Uji');

        $this->actingAs($this->admin())
            ->from('/admin/user/'.$guru->id.'/edit?tab=guru')
            ->put('/admin/user/'.$guru->id, [
                'tab' => 'guru',
                'name' => 'Guru Baru',
                'email' => $guru->email,
                'status' => 'Aktif',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $guru->id, 'name' => 'Guru Uji']);
        $this->assertDatabaseMissing('users', ['name' => 'Guru Baru']);
    }

    public function test_guru_non_name_update_succeeds_when_used_by_jadwal(): void
    {
        $guru = User::factory()->create([
            'role' => 'guru',
            'status' => 'Aktif',
            'name' => 'Guru Uji',
            'nip_nik' => '123456789',
            'mata_pelajaran' => 'Tahsin',
            'jenis_kelamin' => 'laki-laki',
        ]);
        $this->jadwal('Mubtadi A', 'Tahsin', 'Guru Uji');

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$guru->id, [
                'tab' => 'guru',
                'name' => 'Guru Uji',
                'email' => 'guru.baru@example.com',
                'status' => 'Nonaktif',
                'nip_nik' => '987654321',
                'mata_pelajaran' => 'Tafsir',
                'jenis_kelamin' => 'perempuan',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/user?tab=guru');

        $this->assertDatabaseHas('users', [
            'id' => $guru->id,
            'name' => 'Guru Uji',
            'email' => 'guru.baru@example.com',
            'status' => 'Nonaktif',
            'nip_nik' => '987654321',
            'mata_pelajaran' => 'Tafsir',
            'jenis_kelamin' => 'perempuan',
        ]);
    }

    public function test_admin_rename_is_not_blocked_by_guru_jadwal_check(): void
    {
        // Nama admin sengaja dibuat sama dengan nama di jadwal untuk memastikan guard hanya berlaku untuk role guru.
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'Aktif',
            'name' => 'Guru Uji',
        ]);
        $this->jadwal('Mubtadi A', 'Tahsin', 'Guru Uji');

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$admin->id, [
                'tab' => 'admin',
                'name' => 'Admin Baru',
                'email' => $admin->email,
                'status' => 'Aktif',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/user?tab=admin');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'name' => 'Admin Baru']);
    }

    public function test_guru_with_jadwal_cannot_be_deleted(): void
    {
        $guru = User::factory()->create([
            'role' => 'guru',
            'status' => 'Aktif',
            'name' => 'Guru Uji',
        ]);
        $this->jadwal('Mubtadi A', 'Tahsin', 'Guru Uji');

        $this->actingAs($this->admin())
            ->from('/admin/user?tab=guru')
            ->delete('/admin/user/'.$guru->id.'?tab=guru')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $guru->id]);
    }

    public function test_guru_without_jadwal_can_be_deleted(): void
    {
        $guru = User::factory()->create(['role' => 'guru', 'status' => 'Aktif']);

        $this->actingAs($this->admin())
            ->delete('/admin/user/'.$guru->id.'?tab=guru')
            ->assertRedirect('/admin/user?tab=guru');

        $this->assertDatabaseMissing('users', ['id' => $guru->id]);
    }
}
