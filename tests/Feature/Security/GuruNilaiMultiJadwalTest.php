<?php

namespace Tests\Feature\Security;

use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Fase 2D-4: hak akses pengelolaan nilai Guru.
 *
 * Fokus: satu guru dengan dua jadwal (kelas berbeda, mapel sama) harus bisa
 * melihat, membuka, mengisi, dan memperbarui nilai pada keduanya, tanpa
 * pernah bisa menyentuh jadwal/santri/nilai milik guru lain.
 */
class GuruNilaiMultiJadwalTest extends TestCase
{
    use RefreshDatabase;

    // ---------------------------------------------------------
    // 1. Halaman daftar nilai menampilkan seluruh jadwal guru
    // ---------------------------------------------------------

    public function test_guru_melihat_semua_jadwal_miliknya_di_halaman_nilai(): void
    {
        ['ahmad' => $ahmad] = $this->skenario();

        $this->actingAs($ahmad)
            ->get('/guru/nilai')
            ->assertOk()
            ->assertSee('Mubtadi A')
            ->assertSee('Mubtadi B')
            ->assertSee('Tahsin')
            ->assertDontSee('Mubtadi C')
            ->assertDontSee('Tafsir');
    }

    public function test_guru_lain_hanya_melihat_jadwal_miliknya_sendiri(): void
    {
        ['guruLain' => $guruLain] = $this->skenario();

        $this->actingAs($guruLain)
            ->get('/guru/nilai')
            ->assertOk()
            ->assertSee('Mubtadi C')
            ->assertSee('Tafsir')
            ->assertDontSee('Mubtadi A')
            ->assertDontSee('Mubtadi B');
    }

    // ---------------------------------------------------------
    // 2. Halaman input nilai per jadwal
    // ---------------------------------------------------------

    public function test_guru_dapat_membuka_halaman_input_nilai_untuk_setiap_jadwal(): void
    {
        [
            'ahmad' => $ahmad,
            'jadwalA' => $jadwalA,
            'jadwalB' => $jadwalB,
            'santriA1' => $santriA1,
            'santriB1' => $santriB1,
        ] = $this->skenario();

        // Jadwal pertama: hanya santri kelas Mubtadi A.
        $this->actingAs($ahmad)
            ->get('/guru/nilai/'.$jadwalA->id.'/input')
            ->assertOk()
            ->assertSee($santriA1->nama)
            ->assertDontSee($santriB1->nama);

        // Jadwal kedua: hanya santri kelas Mubtadi B.
        $this->actingAs($ahmad)
            ->get('/guru/nilai/'.$jadwalB->id.'/input')
            ->assertOk()
            ->assertSee($santriB1->nama)
            ->assertDontSee($santriA1->nama);
    }

    // ---------------------------------------------------------
    // 3. Simpan nilai pada dua jadwal berbeda
    // ---------------------------------------------------------

    public function test_guru_dapat_menyimpan_nilai_untuk_setiap_jadwal(): void
    {
        [
            'ahmad' => $ahmad,
            'jadwalA' => $jadwalA,
            'jadwalB' => $jadwalB,
            'santriA1' => $santriA1,
            'santriA2' => $santriA2,
            'santriB1' => $santriB1,
        ] = $this->skenario();

        $this->actingAs($ahmad)
            ->post('/guru/nilai/'.$jadwalA->id.'/input', [
                'nilai' => [
                    $santriA1->id => 80,
                    $santriA2->id => 90,
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('nilais', [
            'jadwal_id' => $jadwalA->id,
            'santri_id' => $santriA1->id,
            'nilai' => 80,
        ]);
        $this->assertDatabaseHas('nilais', [
            'jadwal_id' => $jadwalA->id,
            'santri_id' => $santriA2->id,
            'nilai' => 90,
        ]);

        $this->actingAs($ahmad)
            ->post('/guru/nilai/'.$jadwalB->id.'/input', [
                'nilai' => [
                    $santriB1->id => 85,
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('nilais', [
            'jadwal_id' => $jadwalB->id,
            'santri_id' => $santriB1->id,
            'nilai' => 85,
        ]);
        $this->assertDatabaseCount('nilais', 3);
    }

    // ---------------------------------------------------------
    // 4. Edit dan perbarui nilai pada jadwal kedua
    // ---------------------------------------------------------

    public function test_guru_dapat_memperbarui_nilai_pada_jadwal_kedua(): void
    {
        [
            'ahmad' => $ahmad,
            'jadwalB' => $jadwalB,
            'santriB1' => $santriB1,
        ] = $this->skenario();

        Nilai::create([
            'jadwal_id' => $jadwalB->id,
            'santri_id' => $santriB1->id,
            'nilai' => 70,
        ]);

        $this->actingAs($ahmad)
            ->get('/guru/nilai/'.$jadwalB->id.'/edit/'.$santriB1->id)
            ->assertOk()
            ->assertSee('70');

        $this->actingAs($ahmad)
            ->post('/guru/nilai/'.$jadwalB->id.'/edit/'.$santriB1->id, [
                'nilai' => 95,
            ])
            ->assertRedirect('/guru/nilai/'.$jadwalB->id.'/input');

        $this->assertDatabaseHas('nilais', [
            'jadwal_id' => $jadwalB->id,
            'santri_id' => $santriB1->id,
            'nilai' => 95,
        ]);
        $this->assertDatabaseCount('nilais', 1);
    }

    public function test_simpan_ulang_tidak_membuat_baris_nilai_ganda(): void
    {
        [
            'ahmad' => $ahmad,
            'jadwalA' => $jadwalA,
            'santriA1' => $santriA1,
        ] = $this->skenario();

        foreach ([75, 88] as $nilai) {
            $this->actingAs($ahmad)
                ->post('/guru/nilai/'.$jadwalA->id.'/input', [
                    'nilai' => [$santriA1->id => $nilai],
                ])
                ->assertRedirect();
        }

        $this->assertDatabaseCount('nilais', 1);
        $this->assertDatabaseHas('nilais', [
            'jadwal_id' => $jadwalA->id,
            'santri_id' => $santriA1->id,
            'nilai' => 88,
        ]);
    }

    // ---------------------------------------------------------
    // 5. IDOR: jadwal dan nilai guru lain
    // ---------------------------------------------------------

    public function test_guru_tidak_dapat_membuka_atau_menyimpan_nilai_jadwal_guru_lain(): void
    {
        [
            'ahmad' => $ahmad,
            'jadwalLain' => $jadwalLain,
            'santriC1' => $santriC1,
        ] = $this->skenario();

        $this->actingAs($ahmad)
            ->get('/guru/nilai/'.$jadwalLain->id.'/input')
            ->assertForbidden();

        $this->actingAs($ahmad)
            ->post('/guru/nilai/'.$jadwalLain->id.'/input', [
                'nilai' => [$santriC1->id => 99],
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('nilais', [
            'jadwal_id' => $jadwalLain->id,
            'santri_id' => $santriC1->id,
        ]);
    }

    public function test_guru_tidak_dapat_mengedit_nilai_jadwal_guru_lain(): void
    {
        [
            'ahmad' => $ahmad,
            'jadwalLain' => $jadwalLain,
            'santriC1' => $santriC1,
        ] = $this->skenario();

        Nilai::create([
            'jadwal_id' => $jadwalLain->id,
            'santri_id' => $santriC1->id,
            'nilai' => 60,
        ]);

        $this->actingAs($ahmad)
            ->get('/guru/nilai/'.$jadwalLain->id.'/edit/'.$santriC1->id)
            ->assertForbidden();

        $this->actingAs($ahmad)
            ->post('/guru/nilai/'.$jadwalLain->id.'/edit/'.$santriC1->id, [
                'nilai' => 1,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('nilais', [
            'jadwal_id' => $jadwalLain->id,
            'santri_id' => $santriC1->id,
            'nilai' => 60,
        ]);
    }

    // ---------------------------------------------------------
    // 6. Santri dari kelas lain tidak boleh masuk nilai guru
    // ---------------------------------------------------------

    public function test_guru_tidak_dapat_menyisipkan_santri_kelas_lain_ke_nilai_jadwalnya(): void
    {
        [
            'ahmad' => $ahmad,
            'jadwalA' => $jadwalA,
            'jadwalB' => $jadwalB,
            'santriB1' => $santriB1,
            'santriC1' => $santriC1,
        ] = $this->skenario();

        // Santri kelas B ke jadwal kelas A.
        $this->actingAs($ahmad)
            ->post('/guru/nilai/'.$jadwalA->id.'/input', [
                'nilai' => [$santriB1->id => 90],
            ])
            ->assertStatus(422);

        // Santri kelas C ke jadwal kelas A.
        $this->actingAs($ahmad)
            ->post('/guru/nilai/'.$jadwalA->id.'/input', [
                'nilai' => [$santriC1->id => 90],
            ])
            ->assertStatus(422);

        // Santri kelas A ke jadwal kelas B.
        $this->actingAs($ahmad)
            ->post('/guru/nilai/'.$jadwalB->id.'/input', [
                'nilai' => [$santriC1->id => 90],
            ])
            ->assertStatus(422);

        $this->assertDatabaseCount('nilais', 0);
    }

    public function test_guru_tidak_dapat_mengedit_nilai_santri_kelas_lain_pada_jadwalnya(): void
    {
        [
            'ahmad' => $ahmad,
            'jadwalA' => $jadwalA,
            'santriC1' => $santriC1,
        ] = $this->skenario();

        $this->actingAs($ahmad)
            ->get('/guru/nilai/'.$jadwalA->id.'/edit/'.$santriC1->id)
            ->assertNotFound();

        $this->actingAs($ahmad)
            ->post('/guru/nilai/'.$jadwalA->id.'/edit/'.$santriC1->id, [
                'nilai' => 90,
            ])
            ->assertNotFound();

        $this->assertDatabaseCount('nilais', 0);
    }

    // ---------------------------------------------------------
    // 7. Admin dan tamu
    // ---------------------------------------------------------

    public function test_admin_tetap_dapat_mengakses_laporan_nilai(): void
    {
        $this->skenario();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin/nilai')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/nilai/export')
            ->assertOk();
    }

    public function test_tamu_diarahkan_ke_login_saat_membuka_nilai_guru(): void
    {
        $this->get('/guru/nilai')->assertRedirect('/login');
        $this->assertGuest();
    }

    // ---------------------------------------------------------
    // Helper
    // ---------------------------------------------------------

    /**
     * Ahmad Fauzan: Tahsin di Mubtadi A dan Mubtadi B.
     * Guru Lain: Tafsir di Mubtadi C.
     *
     * @return array<string, mixed>
     */
    private function skenario(): array
    {
        $ahmad = User::factory()->create([
            'role' => 'guru',
            'name' => 'Ahmad Fauzan',
        ]);
        $guruLain = User::factory()->create([
            'role' => 'guru',
            'name' => 'Guru Lain',
        ]);

        $jadwalA = Jadwal::create([
            'kelas' => 'Mubtadi A',
            'mata_pelajaran' => 'Tahsin',
            'guru' => 'Ahmad Fauzan',
            'hari' => 'Senin',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
        ]);
        $jadwalB = Jadwal::create([
            'kelas' => 'Mubtadi B',
            'mata_pelajaran' => 'Tahsin',
            'guru' => 'Ahmad Fauzan',
            'hari' => 'Rabu',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
        ]);
        $jadwalLain = Jadwal::create([
            'kelas' => 'Mubtadi C',
            'mata_pelajaran' => 'Tafsir',
            'guru' => 'Guru Lain',
            'hari' => 'Kamis',
            'waktu_mulai' => '10:00',
            'waktu_selesai' => '11:00',
        ]);

        $santriA1 = $this->santri('Santri A Satu', 'Mubtadi A');
        $santriA2 = $this->santri('Santri A Dua', 'Mubtadi A');
        $santriB1 = $this->santri('Santri B Satu', 'Mubtadi B');
        $santriC1 = $this->santri('Santri C Satu', 'Mubtadi C');

        return compact(
            'ahmad',
            'guruLain',
            'jadwalA',
            'jadwalB',
            'jadwalLain',
            'santriA1',
            'santriA2',
            'santriB1',
            'santriC1'
        );
    }

    private function santri(string $nama, string $kelas): Santri
    {
        return Santri::create([
            'nama' => $nama,
            'kelas' => $kelas,
            'status' => 'Aktif',
        ]);
    }
}
