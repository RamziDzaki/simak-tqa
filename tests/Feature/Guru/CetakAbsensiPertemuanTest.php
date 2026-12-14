<?php

namespace Tests\Feature\Guru;

use App\Models\AbsensiSantri;
use App\Models\Jadwal;
use App\Models\Pertemuan;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CetakAbsensiPertemuanTest extends TestCase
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

    private function jadwal(string $guru, string $kelas = 'Kelas A', string $mapel = 'Tahsin'): Jadwal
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

    private function pertemuan(Jadwal $jadwal, int $ke = 1, ?string $tanggal = null): Pertemuan
    {
        return Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'tanggal' => $tanggal ?? now()->toDateString(),
            'pertemuan_ke' => $ke,
        ]);
    }

    private function santri(string $nama, string $kelas = 'Kelas A', string $status = 'Aktif'): Santri
    {
        return Santri::create([
            'nama' => $nama,
            'kelas' => $kelas,
            'status' => $status,
            'qr_code' => 'QR-'.str()->slug($nama),
        ]);
    }

    private function url(Jadwal $jadwal, Pertemuan $pertemuan): string
    {
        return '/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/cetak';
    }

    public function test_guru_dapat_mencetak_rekap_pertemuan_miliknya(): void
    {
        $guru = $this->guru('Guru A');
        $jadwal = $this->jadwal('Guru A');
        $pertemuan = $this->pertemuan($jadwal);

        $hadir = $this->santri('Ahmad Hadir');
        $nonaktif = $this->santri('Budi Nonaktif', 'Kelas A', 'Nonaktif');
        $belum = $this->santri('Cahya Belum');

        AbsensiSantri::create([
            'pertemuan_id' => $pertemuan->id,
            'santri_id' => $hadir->id,
            'status' => 'Hadir',
        ]);

        $this->actingAs($guru)
            ->get($this->url($jadwal, $pertemuan))
            ->assertOk()
            ->assertSee('Rekap Absensi Santri')
            ->assertSee('Pertemuan ke-1')
            ->assertSee('Kelas A')
            ->assertSee('Tahsin')
            ->assertSee('Ahmad Hadir')
            ->assertSee('Budi Nonaktif')
            ->assertSee('Cahya Belum')
            ->assertSee('Hadir: 1')
            ->assertSee('Belum Absen: 2')
            ->assertSee('Nonaktif');
    }

    public function test_guru_tidak_dapat_mencetak_rekap_jadwal_guru_lain(): void
    {
        $guruA = $this->guru('Guru A');
        $guruB = $this->guru('Guru B');
        $jadwalA = $this->jadwal('Guru A');
        $jadwalB = $this->jadwal('Guru B', 'Kelas B');
        $pertemuanA = $this->pertemuan($jadwalA);
        $pertemuanB = $this->pertemuan($jadwalB);

        $this->actingAs($guruA)
            ->get($this->url($jadwalB, $pertemuanB))
            ->assertForbidden();

        // Jadwal sendiri + pertemuan milik guru lain tetap ditolak.
        $this->actingAs($guruA)
            ->get($this->url($jadwalA, $pertemuanB))
            ->assertNotFound();

        $this->actingAs($guruA)
            ->get($this->url($jadwalA, $pertemuanA))
            ->assertOk();
    }

    public function test_tamu_diarahkan_ke_login_dan_admin_ditolak(): void
    {
        $guru = $this->guru('Guru A');
        $jadwal = $this->jadwal('Guru A');
        $pertemuan = $this->pertemuan($jadwal);

        $this->get($this->url($jadwal, $pertemuan))->assertRedirect('/login');

        $this->actingAs($this->admin())
            ->get($this->url($jadwal, $pertemuan))
            ->assertRedirect('/admin/dashboard')
            ->assertSessionHas('akses_ditolak');
    }

    public function test_tabel_pertemuan_tidak_menampilkan_cetak_dan_absensi_manual_tetap_menyediakannya(): void
    {
        $guru = $this->guru('Guru A');
        $jadwal = $this->jadwal('Guru A');
        $pertemuan = $this->pertemuan($jadwal);
        $this->santri('Ahmad Hadir');

        $this->actingAs($guru)
            ->get('/guru/jadwal/'.$jadwal->id.'/pertemuan')
            ->assertOk()
            ->assertSee('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id, false)
            ->assertDontSee($this->url($jadwal, $pertemuan), false);

        $this->actingAs($guru)
            ->get('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual')
            ->assertOk()
            ->assertSee($this->url($jadwal, $pertemuan), false)
            ->assertSee('Cetak Rekap');
    }
}
