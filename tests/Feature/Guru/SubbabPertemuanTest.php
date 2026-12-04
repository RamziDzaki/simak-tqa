<?php

namespace Tests\Feature\Guru;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Pertemuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Fase 2D-7: guru dapat menambah/mengubah subbab pertemuan miliknya.
 */
class SubbabPertemuanTest extends TestCase
{
    use RefreshDatabase;

    private function guru(string $name): User
    {
        return User::factory()->create([
            'name' => $name,
            'role' => 'guru',
            'status' => 'Aktif',
        ]);
    }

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

    private function jadwal(string $guru, string $kelas = 'Mubtadi A', string $mapel = 'Tahsin'): Jadwal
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

    private function pertemuan(Jadwal $jadwal, ?string $subMateri = null, int $ke = 1): Pertemuan
    {
        return Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'tanggal' => now()->toDateString(),
            'pertemuan_ke' => $ke,
            'sub_materi' => $subMateri,
        ]);
    }

    private function updateUrl(Jadwal $jadwal, Pertemuan $pertemuan): string
    {
        return '/guru/jadwal/'.$jadwal->id.'/pertemuan/'.$pertemuan->id.'/subbab';
    }

    private function editUrl(Jadwal $jadwal, Pertemuan $pertemuan): string
    {
        return '/guru/jadwal/'.$jadwal->id.'/pertemuan/'.$pertemuan->id.'/subbab/edit';
    }

    public function test_guru_dapat_menambah_subbab_pada_pertemuan_miliknya(): void
    {
        $guru = $this->guru('Guru A');
        $jadwal = $this->jadwal('Guru A');
        $pertemuan = $this->pertemuan($jadwal);

        $this->actingAs($guru)
            ->put($this->updateUrl($jadwal, $pertemuan), [
                'sub_materi' => '  Makhorijul huruf  ',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/guru/jadwal/'.$jadwal->id.'/pertemuan');

        $this->assertDatabaseHas('pertemuans', [
            'id' => $pertemuan->id,
            'sub_materi' => 'Makhorijul huruf',
        ]);
    }

    public function test_guru_dapat_mengubah_subbab_yang_sudah_ada(): void
    {
        $guru = $this->guru('Guru A');
        $jadwal = $this->jadwal('Guru A');
        $pertemuan = $this->pertemuan($jadwal, 'Materi Lama');

        $this->actingAs($guru)
            ->put($this->updateUrl($jadwal, $pertemuan), [
                'sub_materi' => 'Materi Baru',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/guru/jadwal/'.$jadwal->id.'/pertemuan');

        $this->assertDatabaseHas('pertemuans', [
            'id' => $pertemuan->id,
            'sub_materi' => 'Materi Baru',
        ]);
    }

    public function test_guru_lain_tidak_dapat_mengubah_subbab(): void
    {
        $guruA = $this->guru('Guru A');
        $guruB = $this->guru('Guru B');
        $jadwal = $this->jadwal('Guru A');
        $pertemuan = $this->pertemuan($jadwal);

        $this->actingAs($guruB)
            ->put($this->updateUrl($jadwal, $pertemuan), [
                'sub_materi' => 'Materi Penyusup',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('pertemuans', [
            'id' => $pertemuan->id,
            'sub_materi' => null,
        ]);
    }

    public function test_pertemuan_dari_jadwal_lain_ditolak(): void
    {
        $guru = $this->guru('Guru A');
        $jadwalA = $this->jadwal('Guru A', 'Mubtadi A', 'Tahsin');
        $jadwalB = $this->jadwal('Guru A', 'Mubtadi B', 'Tafsir');
        $pertemuanB = $this->pertemuan($jadwalB);

        $this->actingAs($guru)
            ->put($this->updateUrl($jadwalA, $pertemuanB), [
                'sub_materi' => 'Materi Salah Jadwal',
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('pertemuans', [
            'id' => $pertemuanB->id,
            'sub_materi' => null,
        ]);
    }

    public function test_admin_tidak_dapat_mengubah_subbab_lewat_route_guru(): void
    {
        $admin = $this->admin();
        $guru = $this->guru('Guru A');
        $jadwal = $this->jadwal('Guru A');
        $pertemuan = $this->pertemuan($jadwal);

        $this->actingAs($admin)
            ->put($this->updateUrl($jadwal, $pertemuan), [
                'sub_materi' => 'Materi Admin',
            ])
            ->assertRedirect('/admin/dashboard')
            ->assertSessionHas('akses_ditolak');

        $this->assertDatabaseHas('pertemuans', [
            'id' => $pertemuan->id,
            'sub_materi' => null,
        ]);
    }

    public function test_subbab_kosong_atau_spasi_saja_ditolak(): void
    {
        $guru = $this->guru('Guru A');
        $jadwal = $this->jadwal('Guru A');
        $pertemuan = $this->pertemuan($jadwal, 'Materi Lama');

        foreach (['', '   '] as $nilai) {
            $this->actingAs($guru)
                ->from($this->editUrl($jadwal, $pertemuan))
                ->put($this->updateUrl($jadwal, $pertemuan), [
                    'sub_materi' => $nilai,
                ])
                ->assertSessionHasErrors('sub_materi');
        }

        $this->assertDatabaseHas('pertemuans', [
            'id' => $pertemuan->id,
            'sub_materi' => 'Materi Lama',
        ]);
    }

    public function test_subbab_melebihi_batas_kolom_ditolak(): void
    {
        $guru = $this->guru('Guru A');
        $jadwal = $this->jadwal('Guru A');
        $pertemuan = $this->pertemuan($jadwal);

        $this->actingAs($guru)
            ->from($this->editUrl($jadwal, $pertemuan))
            ->put($this->updateUrl($jadwal, $pertemuan), [
                'sub_materi' => str_repeat('a', 65536),
            ])
            ->assertSessionHasErrors('sub_materi');

        $this->assertDatabaseHas('pertemuans', [
            'id' => $pertemuan->id,
            'sub_materi' => null,
        ]);
    }

    public function test_halaman_edit_hanya_untuk_pemilik_pertemuan(): void
    {
        $guruA = $this->guru('Guru A');
        $guruB = $this->guru('Guru B');
        $jadwal = $this->jadwal('Guru A');
        $pertemuan = $this->pertemuan($jadwal, 'Materi Lama');

        $this->actingAs($guruA)
            ->get($this->editUrl($jadwal, $pertemuan))
            ->assertOk()
            ->assertSee('Materi Lama');

        $this->actingAs($guruB)
            ->get($this->editUrl($jadwal, $pertemuan))
            ->assertForbidden();
    }

    public function test_subbab_tampil_di_daftar_pertemuan_guru(): void
    {
        $guru = $this->guru('Guru A');
        $jadwal = $this->jadwal('Guru A');
        $this->pertemuan($jadwal, 'Materi Tampil Guru');

        $this->actingAs($guru)
            ->get('/guru/jadwal/'.$jadwal->id.'/pertemuan')
            ->assertOk()
            ->assertSee('Materi Tampil Guru');
    }

    public function test_subbab_tampil_di_daftar_pertemuan_admin(): void
    {
        $admin = $this->admin();
        $kelas = $this->kelas('Mubtadi A');
        $jadwal = $this->jadwal('Guru A');
        $this->pertemuan($jadwal, 'Materi Tampil Admin');

        $this->actingAs($admin)
            ->get('/admin/jadwal/'.$kelas->id.'/daftar-pertemuan')
            ->assertOk()
            ->assertSee('Materi Tampil Admin');
    }

    public function test_guest_diarahkan_ke_login_saat_mengubah_subbab(): void
    {
        $jadwal = $this->jadwal('Guru A');
        $pertemuan = $this->pertemuan($jadwal);

        $this->put($this->updateUrl($jadwal, $pertemuan), [
            'sub_materi' => 'Materi Tamu',
        ])->assertRedirect('/login');

        $this->assertDatabaseHas('pertemuans', [
            'id' => $pertemuan->id,
            'sub_materi' => null,
        ]);
    }
}
