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

    // ---------------------------------------------------------
    // Kapasitas kelas saat diedit
    // ---------------------------------------------------------

    public function test_kapasitas_kelas_tidak_bisa_diturunkan_di_bawah_jumlah_santri(): void
    {
        $kelas = $this->kelas('Mubtadi A', 5);
        $this->santri('Mubtadi A', 'Santri Satu');
        $this->santri('Mubtadi A', 'Santri Dua');

        $this->actingAs($this->admin())
            ->from('/admin/kelas/'.$kelas->id.'/edit')
            ->put('/admin/kelas/'.$kelas->id, [
                'nama_kelas' => 'Mubtadi A',
                'ruangan' => null,
                'kapasitas' => 1,
                'status' => 'Tersedia',
            ])
            ->assertSessionHasErrors('kapasitas');

        $this->assertDatabaseHas('kelas', ['id' => $kelas->id, 'kapasitas' => 5]);
    }

    public function test_kapasitas_kelas_bisa_diturunkan_sampai_sejumlah_santri(): void
    {
        $kelas = $this->kelas('Mubtadi A', 5);
        $this->santri('Mubtadi A', 'Santri Satu');
        $this->santri('Mubtadi A', 'Santri Dua');

        $this->actingAs($this->admin())
            ->put('/admin/kelas/'.$kelas->id, [
                'nama_kelas' => 'Mubtadi A',
                'ruangan' => null,
                'kapasitas' => 2,
                'status' => 'Tersedia',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/kelas');

        $this->assertDatabaseHas('kelas', ['id' => $kelas->id, 'kapasitas' => 2]);
    }

    public function test_kapasitas_tidak_bisa_diturunkan_di_bawah_jumlah_santri_nonaktif(): void
    {
        $kelas = $this->kelas('Mubtadi A', 3);
        $this->santri('Mubtadi A', 'Santri Aktif', 'Aktif');
        $this->santri('Mubtadi A', 'Santri Nonaktif', 'Nonaktif');

        $this->actingAs($this->admin())
            ->from('/admin/kelas/'.$kelas->id.'/edit')
            ->put('/admin/kelas/'.$kelas->id, [
                'nama_kelas' => 'Mubtadi A',
                'ruangan' => null,
                'kapasitas' => 1,
                'status' => 'Tersedia',
            ])
            ->assertSessionHasErrors('kapasitas');

        $this->assertDatabaseHas('kelas', ['id' => $kelas->id, 'kapasitas' => 3]);
    }

    public function test_pesan_kapasitas_tidak_menyarankan_menonaktifkan_santri(): void
    {
        $kelas = $this->kelas('Mubtadi A', 5);
        $this->santri('Mubtadi A', 'Santri Satu');
        $this->santri('Mubtadi A', 'Santri Dua');

        $this->actingAs($this->admin())
            ->from('/admin/kelas/'.$kelas->id.'/edit')
            ->put('/admin/kelas/'.$kelas->id, [
                'nama_kelas' => 'Mubtadi A',
                'ruangan' => null,
                'kapasitas' => 1,
                'status' => 'Tersedia',
            ])
            ->assertSessionHasErrors('kapasitas');

        $pesan = strtolower((string) session('errors')->first('kapasitas'));

        $this->assertStringNotContainsString('nonaktifkan', $pesan);
        $this->assertStringContainsString('termasuk yang berstatus nonaktif', $pesan);
        $this->assertStringContainsString('pindahkan santri ke kelas lain', $pesan);
    }
}
