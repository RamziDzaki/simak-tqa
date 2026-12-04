<?php

namespace Tests\Feature\Admin;

use App\Models\Kelas;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Fase 2D-7: validasi kapasitas kelas saat santri ditambah atau pindah kelas.
 */
class SantriCapacityTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'Aktif',
        ]);
    }

    private function kelas(string $nama, int $kapasitas): Kelas
    {
        return Kelas::create([
            'nama_kelas' => $nama,
            'ruangan' => null,
            'kapasitas' => $kapasitas,
            'status' => 'Tersedia',
        ]);
    }

    private function santri(string $kelas, string $nama = 'Santri Uji', string $status = 'Aktif'): Santri
    {
        return Santri::create([
            'nama' => $nama,
            'kelas' => $kelas,
            'status' => $status,
        ]);
    }

    public function test_santri_tidak_bisa_ditambah_ke_kelas_penuh(): void
    {
        $this->kelas('Mubtadi A', 1);
        $this->santri('Mubtadi A');

        $this->actingAs($this->admin())
            ->post('/admin/user', [
                'tab' => 'santri',
                'nama' => 'Santri Baru',
                'kelas' => 'Mubtadi A',
                'status' => 'Aktif',
            ])
            ->assertSessionHasErrors('kelas');

        $this->assertDatabaseCount('santris', 1);
        $this->assertDatabaseMissing('santris', ['nama' => 'Santri Baru']);
    }

    public function test_santri_bisa_ditambah_saat_kelas_masih_ada_slot(): void
    {
        $this->kelas('Mubtadi A', 2);
        $this->santri('Mubtadi A');

        $this->actingAs($this->admin())
            ->post('/admin/user', [
                'tab' => 'santri',
                'nama' => 'Santri Baru',
                'kelas' => 'Mubtadi A',
                'status' => 'Aktif',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/user?tab=santri');

        $this->assertDatabaseHas('santris', [
            'nama' => 'Santri Baru',
            'kelas' => 'Mubtadi A',
        ]);
        $this->assertSame(2, Santri::where('kelas', 'Mubtadi A')->count());
    }

    public function test_santri_tidak_bisa_dipindah_ke_kelas_penuh(): void
    {
        $this->kelas('Mubtadi A', 2);
        $this->kelas('Mubtadi B', 1);
        $santri = $this->santri('Mubtadi A', 'Santri Pindah');
        $this->santri('Mubtadi B', 'Penghuni Kelas B');

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$santri->id, [
                'tab' => 'santri',
                'nama' => 'Santri Pindah',
                'kelas' => 'Mubtadi B',
                'status' => 'Aktif',
            ])
            ->assertSessionHasErrors('kelas');

        $this->assertDatabaseHas('santris', [
            'id' => $santri->id,
            'kelas' => 'Mubtadi A',
        ]);
        $this->assertSame(1, Santri::where('kelas', 'Mubtadi B')->count());
    }

    public function test_santri_bisa_dipindah_saat_kelas_tujuan_masih_ada_slot(): void
    {
        // Kelas asal penuh; kepenuhan kelas asal tidak boleh menghalangi pindah.
        $this->kelas('Mubtadi A', 1);
        $this->kelas('Mubtadi B', 2);
        $santri = $this->santri('Mubtadi A', 'Santri Pindah');

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$santri->id, [
                'tab' => 'santri',
                'nama' => 'Santri Pindah',
                'kelas' => 'Mubtadi B',
                'status' => 'Aktif',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/user?tab=santri');

        $this->assertDatabaseHas('santris', [
            'id' => $santri->id,
            'kelas' => 'Mubtadi B',
        ]);
    }

    public function test_edit_santri_tanpa_pindah_kelas_tetap_boleh_saat_kelas_penuh(): void
    {
        $this->kelas('Mubtadi A', 1);
        $santri = $this->santri('Mubtadi A');

        $this->actingAs($this->admin())
            ->put('/admin/user/'.$santri->id, [
                'tab' => 'santri',
                'nama' => 'Nama Baru',
                'kelas' => 'Mubtadi A',
                'status' => 'Nonaktif',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/user?tab=santri');

        $this->assertDatabaseHas('santris', [
            'id' => $santri->id,
            'nama' => 'Nama Baru',
            'kelas' => 'Mubtadi A',
            'status' => 'Nonaktif',
        ]);
    }

    public function test_santri_nonaktif_tetap_dihitung_sebagai_penghuni_kelas(): void
    {
        $this->kelas('Mubtadi A', 1);
        $this->santri('Mubtadi A', 'Santri Nonaktif', 'Nonaktif');

        $this->actingAs($this->admin())
            ->post('/admin/user', [
                'tab' => 'santri',
                'nama' => 'Santri Baru',
                'kelas' => 'Mubtadi A',
                'status' => 'Aktif',
            ])
            ->assertSessionHasErrors('kelas');

        $this->assertDatabaseCount('santris', 1);
    }
}
