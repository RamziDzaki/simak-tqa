<?php

namespace Tests\Feature\Ui;

use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * P1-5: kolom pencarian yang tidak punya filter (controller/JS) disembunyikan.
 * Pencarian yang benar-benar berfungsi tetap dipertahankan.
 */
class HiddenSearchTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'Aktif',
        ]);
    }

    private function guru(): User
    {
        return User::factory()->create([
            'role' => 'guru',
            'status' => 'Aktif',
        ]);
    }

    public function test_kolom_pencarian_mati_tidak_tampil_di_halaman_admin(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get('/admin/jadwal')
            ->assertOk()
            ->assertDontSee('Cari Kelas...', false);

        $this->actingAs($admin)
            ->get('/admin/mata-pelajaran')
            ->assertOk()
            ->assertDontSee('Cari Mata Pelajaran...', false);

        $this->actingAs($admin)
            ->get('/admin/ruangan')
            ->assertOk()
            ->assertDontSee('Cari Ruangan...', false);
    }

    public function test_kolom_pencarian_mati_tidak_tampil_di_halaman_guru(): void
    {
        $guru = $this->guru();

        $this->actingAs($guru)
            ->get('/guru/absensi')
            ->assertOk()
            ->assertDontSee('Cari Kelas...', false);

        $this->actingAs($guru)
            ->get('/guru/jadwal')
            ->assertOk()
            ->assertDontSee('Cari Kelas...', false);

        $this->actingAs($guru)
            ->get('/guru/nilai')
            ->assertOk()
            ->assertDontSee('Cari Kelas...', false);
    }

    public function test_pencarian_user_yang_berfungsi_tetap_ada(): void
    {
        $admin = $this->admin();

        Santri::create(['nama' => 'Ahmad Fauzi', 'kelas' => 'Mubtadi A', 'status' => 'Aktif']);
        Santri::create(['nama' => 'Budi Santoso', 'kelas' => 'Mubtadi A', 'status' => 'Aktif']);

        $this->actingAs($admin)
            ->get('/admin/user?tab=santri&q=Ahmad')
            ->assertOk()
            ->assertSee('Cari santri...', false)
            ->assertSee('Ahmad Fauzi')
            ->assertDontSee('Budi Santoso');
    }
}
