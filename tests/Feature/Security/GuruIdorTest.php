<?php

namespace Tests\Feature\Security;

use App\Models\AbsensiGuru;
use App\Models\AbsensiSantri;
use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\Pertemuan;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruIdorTest extends TestCase
{
    use RefreshDatabase;

    // ---------------------------------------------------------
    // 1. Guru A tidak dapat membuka jadwal Guru B
    // ---------------------------------------------------------

    public function test_guru_cannot_open_other_guru_schedule(): void
    {
        [$guruA, $guruB, $jadwalA, $jadwalB] = $this->duaGuruDenganJadwal();

        $this->actingAs($guruA)
            ->get('/guru/jadwal/'.$jadwalB->id.'/pertemuan')
            ->assertRedirect('/guru/jadwal');

        // Jadwal sendiri tetap bisa dibuka.
        $this->actingAs($guruA)
            ->get('/guru/jadwal/'.$jadwalA->id.'/pertemuan')
            ->assertOk();
    }

    // ---------------------------------------------------------
    // 2. Guru A tidak dapat membuka pertemuan Guru B
    // ---------------------------------------------------------

    public function test_guru_cannot_open_other_guru_meeting(): void
    {
        [$guruA, $guruB, $jadwalA, $jadwalB] = $this->duaGuruDenganJadwal();
        $pertemuanA = $this->buatPertemuan($jadwalA);
        $pertemuanB = $this->buatPertemuan($jadwalB);

        $this->actingAs($guruA)
            ->get('/guru/jadwal/'.$jadwalB->id.'/absensi/'.$pertemuanB->id)
            ->assertForbidden();

        // ID jadwal sendiri + pertemuan milik guru lain tetap ditolak.
        $this->actingAs($guruA)
            ->get('/guru/jadwal/'.$jadwalA->id.'/absensi/'.$pertemuanB->id)
            ->assertNotFound();

        // Kombinasi yang benar tetap bisa dibuka.
        $this->actingAs($guruA)
            ->get('/guru/jadwal/'.$jadwalA->id.'/absensi/'.$pertemuanA->id)
            ->assertOk();
    }

    // ---------------------------------------------------------
    // 3 & 4. Guru A tidak dapat mengubah / menghapus absensi Guru B
    // ---------------------------------------------------------

    public function test_guru_cannot_change_other_guru_attendance(): void
    {
        [$guruA, $guruB, $jadwalA, $jadwalB] = $this->duaGuruDenganJadwal();
        $pertemuanB = $this->buatPertemuan($jadwalB);
        $santriB = $this->buatSantri('Kelas B');

        AbsensiSantri::create([
            'pertemuan_id' => $pertemuanB->id,
            'santri_id' => $santriB->id,
            'status' => 'Hadir',
            'keterangan' => 'Scan QR',
        ]);

        $this->actingAs($guruA)
            ->post('/guru/jadwal/'.$jadwalB->id.'/absensi/'.$pertemuanB->id.'/manual', [
                'status' => [$santriB->id => 'Alfa'],
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuanB->id,
            'santri_id' => $santriB->id,
            'status' => 'Hadir',
        ]);
    }

    public function test_guru_cannot_delete_other_guru_attendance(): void
    {
        [$guruA, $guruB, $jadwalA, $jadwalB] = $this->duaGuruDenganJadwal();
        $pertemuanB = $this->buatPertemuan($jadwalB);
        $santriB = $this->buatSantri('Kelas B');

        AbsensiSantri::create([
            'pertemuan_id' => $pertemuanB->id,
            'santri_id' => $santriB->id,
            'status' => 'Hadir',
        ]);

        // Jadwal sendiri + pertemuan milik guru lain harus ditolak (404),
        // dan absensi pertemuan tersebut tidak boleh terhapus.
        $this->actingAs($guruA)
            ->post('/guru/jadwal/'.$jadwalA->id.'/absensi/'.$pertemuanB->id.'/manual', [
                'status' => [$santriB->id => 'Alfa'],
            ])
            ->assertNotFound();

        $this->assertDatabaseCount('absensi_santris', 1);
        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuanB->id,
            'santri_id' => $santriB->id,
            'status' => 'Hadir',
        ]);
    }

    // ---------------------------------------------------------
    // 5. Guru A tidak dapat memasukkan santri dari kelas lain
    // ---------------------------------------------------------

    public function test_guru_cannot_insert_student_from_other_class(): void
    {
        [$guruA, $guruB, $jadwalA, $jadwalB] = $this->duaGuruDenganJadwal();
        $pertemuanA = $this->buatPertemuan($jadwalA);
        $santriB = $this->buatSantri('Kelas B');

        $this->actingAs($guruA)
            ->post('/guru/jadwal/'.$jadwalA->id.'/absensi/'.$pertemuanA->id.'/manual', [
                'status' => [$santriB->id => 'Hadir'],
            ])
            ->assertStatus(422);

        $this->assertDatabaseMissing('absensi_santris', [
            'pertemuan_id' => $pertemuanA->id,
            'santri_id' => $santriB->id,
        ]);
    }

    // ---------------------------------------------------------
    // 6. Guru A tetap dapat menyimpan absensi kelasnya sendiri
    // ---------------------------------------------------------

    public function test_guru_can_save_own_class_attendance(): void
    {
        [$guruA, $guruB, $jadwalA, $jadwalB] = $this->duaGuruDenganJadwal();
        $pertemuanA = $this->buatPertemuan($jadwalA);
        $santriA1 = $this->buatSantri('Kelas A');
        $santriA2 = $this->buatSantri('Kelas A');

        $this->actingAs($guruA)
            ->post('/guru/jadwal/'.$jadwalA->id.'/absensi/'.$pertemuanA->id.'/manual', [
                'status' => [
                    $santriA1->id => 'Hadir',
                    $santriA2->id => 'Izin',
                ],
            ])
            ->assertRedirect('/guru/jadwal/'.$jadwalA->id.'/absensi/'.$pertemuanA->id.'/manual');

        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuanA->id,
            'santri_id' => $santriA1->id,
            'status' => 'Hadir',
        ]);

        $this->assertDatabaseHas('absensi_santris', [
            'pertemuan_id' => $pertemuanA->id,
            'santri_id' => $santriA2->id,
            'status' => 'Izin',
        ]);
    }

    // ---------------------------------------------------------
    // 7. Guru A tidak dapat melihat nilai Guru B
    // ---------------------------------------------------------

    public function test_guru_cannot_view_other_guru_grades(): void
    {
        [$guruA, $guruB, $jadwalA, $jadwalB] = $this->duaGuruDenganJadwal();
        $santriB = $this->buatSantri('Kelas B');

        Nilai::create([
            'jadwal_id' => $jadwalB->id,
            'santri_id' => $santriB->id,
            'nilai' => 80,
        ]);

        $this->actingAs($guruA)
            ->get('/guru/nilai/'.$jadwalB->id.'/input')
            ->assertForbidden();

        $this->actingAs($guruA)
            ->get('/guru/nilai/'.$jadwalA->id.'/input')
            ->assertOk();
    }

    // ---------------------------------------------------------
    // 8. Guru A tidak dapat mengubah nilai Guru B
    // ---------------------------------------------------------

    public function test_guru_cannot_change_other_guru_grades(): void
    {
        [$guruA, $guruB, $jadwalA, $jadwalB] = $this->duaGuruDenganJadwal();
        $santriB = $this->buatSantri('Kelas B');

        Nilai::create([
            'jadwal_id' => $jadwalB->id,
            'santri_id' => $santriB->id,
            'nilai' => 80,
        ]);

        $this->actingAs($guruA)
            ->post('/guru/nilai/'.$jadwalB->id.'/input', [
                'nilai' => [$santriB->id => 10],
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('nilais', [
            'jadwal_id' => $jadwalB->id,
            'santri_id' => $santriB->id,
            'nilai' => 80,
        ]);
    }

    public function test_guru_cannot_edit_other_guru_single_grade(): void
    {
        [$guruA, $guruB, $jadwalA, $jadwalB] = $this->duaGuruDenganJadwal();
        $santriB = $this->buatSantri('Kelas B');

        Nilai::create([
            'jadwal_id' => $jadwalB->id,
            'santri_id' => $santriB->id,
            'nilai' => 75,
        ]);

        $this->actingAs($guruA)
            ->get('/guru/nilai/'.$jadwalB->id.'/edit/'.$santriB->id)
            ->assertForbidden();

        $this->actingAs($guruA)
            ->post('/guru/nilai/'.$jadwalB->id.'/edit/'.$santriB->id, ['nilai' => 5])
            ->assertForbidden();

        $this->assertDatabaseHas('nilais', [
            'jadwal_id' => $jadwalB->id,
            'santri_id' => $santriB->id,
            'nilai' => 75,
        ]);
    }

    // ---------------------------------------------------------
    // 9. Guru A tidak dapat mengubah nilai santri dari kelas lain
    // ---------------------------------------------------------

    public function test_guru_cannot_set_grade_for_student_from_other_class(): void
    {
        [$guruA, $guruB, $jadwalA, $jadwalB] = $this->duaGuruDenganJadwal();
        $santriB = $this->buatSantri('Kelas B');

        $this->actingAs($guruA)
            ->post('/guru/nilai/'.$jadwalA->id.'/input', [
                'nilai' => [$santriB->id => 90],
            ])
            ->assertStatus(422);

        $this->assertDatabaseMissing('nilais', [
            'jadwal_id' => $jadwalA->id,
            'santri_id' => $santriB->id,
        ]);

        $this->actingAs($guruA)
            ->post('/guru/nilai/'.$jadwalA->id.'/edit/'.$santriB->id, ['nilai' => 90])
            ->assertNotFound();

        $this->assertDatabaseMissing('nilais', [
            'jadwal_id' => $jadwalA->id,
            'santri_id' => $santriB->id,
        ]);
    }

    // ---------------------------------------------------------
    // 10. Guru A tidak dapat mencatat absensi guru pada jadwal Guru B
    // ---------------------------------------------------------

    public function test_guru_cannot_record_teacher_attendance_on_other_schedule(): void
    {
        [$guruA, $guruB, $jadwalA, $jadwalB] = $this->duaGuruDenganJadwal();

        $this->actingAs($guruA)
            ->get('/guru/absensi/'.$jadwalB->id.'/absen')
            ->assertForbidden();

        $this->assertDatabaseMissing('absensi_gurus', [
            'user_id' => $guruA->id,
            'jadwal_id' => $jadwalB->id,
        ]);

        // Jadwal sendiri tetap bisa dipakai untuk absen.
        $this->actingAs($guruA)
            ->get('/guru/absensi/'.$jadwalA->id.'/absen');

        $this->assertDatabaseHas('absensi_gurus', [
            'user_id' => $guruA->id,
            'jadwal_id' => $jadwalA->id,
        ]);
    }

    // ---------------------------------------------------------
    // 11. Guru A tidak dapat membuka detail absensi Guru B
    // ---------------------------------------------------------

    public function test_guru_cannot_open_other_guru_attendance_detail(): void
    {
        [$guruA, $guruB, $jadwalA, $jadwalB] = $this->duaGuruDenganJadwal();

        $this->actingAs($guruA)
            ->get('/guru/absensi/'.$jadwalB->id.'/detail')
            ->assertForbidden();

        $this->actingAs($guruA)
            ->get('/guru/absensi/'.$jadwalA->id.'/detail')
            ->assertOk();
    }

    // ---------------------------------------------------------
    // 12 & 13. Regresi hak akses area admin
    // ---------------------------------------------------------

    public function test_admin_can_still_access_admin_area(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/user')
            ->assertOk();
    }

    public function test_guru_still_cannot_access_admin_area(): void
    {
        $guru = User::factory()->create(['role' => 'guru']);

        $this->actingAs($guru)
            ->get('/admin/dashboard')
            ->assertRedirect('/guru/dashboard');

        $this->actingAs($guru)
            ->get('/admin/user')
            ->assertRedirect('/guru/dashboard');
    }

    // ---------------------------------------------------------
    // Helper
    // ---------------------------------------------------------

    /**
     * @return array{0: User, 1: User, 2: Jadwal, 3: Jadwal}
     */
    private function duaGuruDenganJadwal(): array
    {
        $guruA = User::factory()->create(['role' => 'guru', 'name' => 'Guru A']);
        $guruB = User::factory()->create(['role' => 'guru', 'name' => 'Guru B']);

        $jadwalA = Jadwal::create([
            'kelas' => 'Kelas A',
            'mata_pelajaran' => 'Tahsin',
            'guru' => 'Guru A',
            'hari' => 'Senin',
            'waktu_mulai' => '08:00',
            'waktu_selesai' => '09:00',
        ]);

        $jadwalB = Jadwal::create([
            'kelas' => 'Kelas B',
            'mata_pelajaran' => 'Tafsir',
            'guru' => 'Guru B',
            'hari' => 'Senin',
            'waktu_mulai' => '09:00',
            'waktu_selesai' => '10:00',
        ]);

        return [$guruA, $guruB, $jadwalA, $jadwalB];
    }

    private function buatPertemuan(Jadwal $jadwal): Pertemuan
    {
        return Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'tanggal' => now()->toDateString(),
            'pertemuan_ke' => 1,
        ]);
    }

    private function buatSantri(string $kelas): Santri
    {
        return Santri::create([
            'nama' => 'Santri '.$kelas.' '.fake()->unique()->numberBetween(1, 999999),
            'kelas' => $kelas,
            'status' => 'Aktif',
        ]);
    }
}
