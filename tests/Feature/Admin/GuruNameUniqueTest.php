<?php

namespace Tests\Feature\Admin;

use App\Models\Jadwal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruNameUniqueTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'Aktif',
        ]);
    }

    private function guru(string $nama, string $status = 'Aktif'): User
    {
        return User::factory()->create([
            'role' => 'guru',
            'status' => $status,
            'name' => $nama,
        ]);
    }

    private function jadwal(string $guru): Jadwal
    {
        return Jadwal::create([
            'kelas' => 'Mubtadi A',
            'mata_pelajaran' => 'Tahsin',
            'guru' => $guru,
            'hari' => 'Senin',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
        ]);
    }

    private function payload(string $nama, string $email = 'guru.baru@example.com'): array
    {
        return [
            'tab' => 'guru',
            'name' => $nama,
            'email' => $email,
            'password' => 'password123',
            'status' => 'Aktif',
        ];
    }

    // ---------------------------------------------------------
    // Tambah guru
    // ---------------------------------------------------------

    public function test_store_rejects_duplicate_guru_name(): void
    {
        $this->guru('Ahmad Fauzan');

        $this->actingAs($this->admin())
            ->post('/admin/user', $this->payload('Ahmad Fauzan'))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('users', ['email' => 'guru.baru@example.com']);
    }

    public function test_store_rejects_duplicate_guru_name_with_different_case(): void
    {
        $this->guru('Ahmad Fauzan');

        $this->actingAs($this->admin())
            ->post('/admin/user', $this->payload('AHMAD FAUZAN'))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('users', ['email' => 'guru.baru@example.com']);
    }

    public function test_store_rejects_duplicate_guru_name_with_extra_spaces(): void
    {
        $this->guru('Ahmad Fauzan');

        $this->actingAs($this->admin())
            ->post('/admin/user', $this->payload("  Ahmad\u{00A0}\u{00A0}  Fauzan  "))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('users', ['email' => 'guru.baru@example.com']);
    }

    public function test_store_rejects_name_of_inactive_guru(): void
    {
        $this->guru('Nur Hidayah', 'Nonaktif');

        $this->actingAs($this->admin())
            ->post('/admin/user', $this->payload('  nur   hidayah '))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('users', ['email' => 'guru.baru@example.com']);
    }

    public function test_store_rapikan_spasi_nama_guru(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/user', $this->payload("  Ahmad   Fauzan  "))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'name' => 'Ahmad Fauzan',
            'role' => 'guru',
        ]);
    }

    public function test_store_allows_same_name_as_admin(): void
    {
        User::factory()->create([
            'role' => 'admin',
            'status' => 'Aktif',
            'name' => 'Sama Nama',
        ]);

        $this->actingAs($this->admin())
            ->post('/admin/user', $this->payload('Sama Nama'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'name' => 'Sama Nama',
            'role' => 'guru',
        ]);
    }

    public function test_store_rejects_invalid_tab(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/user', array_merge($this->payload('Guru Baru'), [
                'tab' => 'pemilik',
            ]))
            ->assertSessionHasErrors('tab');

        $this->assertDatabaseMissing('users', ['email' => 'guru.baru@example.com']);
    }

    // ---------------------------------------------------------
    // Edit guru
    // ---------------------------------------------------------

    public function test_update_rejects_renaming_to_another_guru_name(): void
    {
        $guru = $this->guru('Ahmad Fauzan');
        $this->guru('Siti Aisyah');

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$guru->id, [
                'tab' => 'guru',
                'name' => '  SITI   AISYAH ',
                'email' => $guru->email,
                'status' => 'Aktif',
            ])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseHas('users', [
            'id' => $guru->id,
            'name' => 'Ahmad Fauzan',
        ]);
    }

    public function test_update_rejects_renaming_to_inactive_guru_name(): void
    {
        $guru = $this->guru('Guru Aktif');
        $this->guru('Guru Nonaktif', 'Nonaktif');

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$guru->id, [
                'tab' => 'guru',
                'name' => 'guru nonaktif',
                'email' => $guru->email,
                'status' => 'Aktif',
            ])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseHas('users', [
            'id' => $guru->id,
            'name' => 'Guru Aktif',
        ]);
    }

    public function test_update_without_name_change_keeps_stored_name(): void
    {
        $guru = $this->guru('Guru  Spasi');

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$guru->id, [
                'tab' => 'guru',
                'name' => '  Guru   Spasi ',
                'email' => $guru->email,
                'status' => 'Aktif',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $guru->id,
            'name' => 'Guru  Spasi',
        ]);
    }

    public function test_update_name_with_different_letter_case_keeps_stored_name(): void
    {
        $guru = $this->guru('Guru Uji');

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$guru->id, [
                'tab' => 'guru',
                'name' => 'guru uji',
                'email' => $guru->email,
                'status' => 'Aktif',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $guru->id,
            'name' => 'Guru Uji',
        ]);
    }

    public function test_update_rename_rapikan_spasi_nama_guru(): void
    {
        $guru = $this->guru('Guru Lama');

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$guru->id, [
                'tab' => 'guru',
                'name' => '  Guru   Baru ',
                'email' => $guru->email,
                'status' => 'Aktif',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $guru->id,
            'name' => 'Guru Baru',
        ]);
    }

    public function test_update_rename_rejected_when_guru_has_jadwal(): void
    {
        $guru = $this->guru('Guru Lama');
        $this->jadwal('Guru Lama');

        $this->actingAs($this->admin())
            ->from('/admin/user/'.$guru->id.'/edit?tab=guru')
            ->put('/admin/user/'.$guru->id, [
                'tab' => 'guru',
                'name' => '  Guru   Baru ',
                'email' => $guru->email,
                'status' => 'Aktif',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id' => $guru->id,
            'name' => 'Guru Lama',
        ]);
    }

    public function test_update_spacing_only_change_allowed_when_guru_has_jadwal(): void
    {
        $guru = $this->guru('Guru Lama');
        $this->jadwal('Guru Lama');

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$guru->id, [
                'tab' => 'guru',
                'name' => '  Guru   Lama ',
                'email' => $guru->email,
                'status' => 'Aktif',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $guru->id,
            'name' => 'Guru Lama',
        ]);
    }

    public function test_update_rejects_invalid_tab(): void
    {
        $guru = $this->guru('Guru Uji');

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$guru->id, [
                'tab' => 'pemilik',
                'name' => 'Guru Baru',
                'email' => $guru->email,
                'status' => 'Aktif',
            ])
            ->assertSessionHasErrors('tab');

        $this->assertDatabaseHas('users', [
            'id' => $guru->id,
            'name' => 'Guru Uji',
        ]);
    }
}
