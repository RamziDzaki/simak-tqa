<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * P2-2: tab harus cocok dengan data yang diubah/dihapus.
 * Contoh serangan: mengubah admin lewat tab=guru, atau menghapus guru
 * lewat tab=admin.
 */
class UserTabMismatchTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'Aktif',
        ]);
    }

    private function guru(string $nama = 'Guru Uji', string $email = 'guru@example.com'): User
    {
        return User::factory()->create([
            'name' => $nama,
            'email' => $email,
            'role' => 'guru',
            'status' => 'Aktif',
        ]);
    }

    private function adminLain(): User
    {
        return User::factory()->create([
            'name' => 'Admin Lain',
            'email' => 'admin.lain@example.com',
            'role' => 'admin',
            'status' => 'Aktif',
        ]);
    }

    // ---------------------------------------------------------
    // Edit
    // ---------------------------------------------------------

    public function test_edit_admin_lewat_tab_guru_ditolak(): void
    {
        $admin = $this->admin();
        $target = $this->adminLain();

        $this->actingAs($admin)
            ->get('/admin/user/'.$target->id.'/edit?tab=guru')
            ->assertNotFound();
    }

    public function test_edit_guru_lewat_tab_admin_ditolak(): void
    {
        $admin = $this->admin();
        $guru = $this->guru();

        $this->actingAs($admin)
            ->get('/admin/user/'.$guru->id.'/edit?tab=admin')
            ->assertNotFound();
    }

    // ---------------------------------------------------------
    // Update
    // ---------------------------------------------------------

    public function test_update_admin_lewat_tab_guru_ditolak_dan_data_tidak_berubah(): void
    {
        $admin = $this->admin();
        $target = $this->adminLain();

        $this->actingAs($admin)
            ->put('/admin/user/'.$target->id, [
                'tab' => 'guru',
                'name' => 'Nama Diubah',
                'email' => $target->email,
                'status' => 'Aktif',
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'name' => 'Admin Lain',
            'role' => 'admin',
        ]);
    }

    public function test_update_guru_lewat_tab_admin_ditolak_dan_data_tidak_berubah(): void
    {
        $admin = $this->admin();
        $guru = $this->guru();

        $this->actingAs($admin)
            ->put('/admin/user/'.$guru->id, [
                'tab' => 'admin',
                'name' => 'Nama Diubah',
                'email' => $guru->email,
                'status' => 'Aktif',
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('users', [
            'id' => $guru->id,
            'name' => 'Guru Uji',
            'role' => 'guru',
        ]);
    }

    // ---------------------------------------------------------
    // Hapus
    // ---------------------------------------------------------

    public function test_hapus_admin_lewat_tab_guru_ditolak(): void
    {
        $admin = $this->admin();
        $target = $this->adminLain();

        $this->actingAs($admin)
            ->delete('/admin/user/'.$target->id.'?tab=guru')
            ->assertNotFound();

        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }

    public function test_hapus_guru_lewat_tab_admin_ditolak(): void
    {
        $admin = $this->admin();
        $guru = $this->guru();

        $this->actingAs($admin)
            ->delete('/admin/user/'.$guru->id.'?tab=admin')
            ->assertNotFound();

        $this->assertDatabaseHas('users', ['id' => $guru->id]);
    }

    // ---------------------------------------------------------
    // Tab yang cocok tetap berjalan
    // ---------------------------------------------------------

    public function test_update_dengan_tab_yang_cocok_tetap_berhasil(): void
    {
        $admin = $this->admin();
        $guru = $this->guru();

        $this->actingAs($admin)
            ->put('/admin/user/'.$guru->id, [
                'tab' => 'guru',
                'name' => 'Guru Baru',
                'email' => $guru->email,
                'status' => 'Aktif',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/user?tab=guru');

        $this->assertDatabaseHas('users', [
            'id' => $guru->id,
            'name' => 'Guru Baru',
            'role' => 'guru',
        ]);
    }

    public function test_hapus_dengan_tab_yang_cocok_tetap_berhasil(): void
    {
        $admin = $this->admin();
        $guru = $this->guru();

        $this->actingAs($admin)
            ->delete('/admin/user/'.$guru->id.'?tab=guru')
            ->assertRedirect('/admin/user?tab=guru');

        $this->assertDatabaseMissing('users', ['id' => $guru->id]);
    }
}
