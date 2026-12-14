<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Pertemuan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_guru_displays_schedule_room_and_dashboard_sections(): void
    {
        $guru = User::factory()->create([
            'name' => 'Guru Contoh',
            'role' => 'guru',
            'status' => 'Aktif',
        ]);

        Kelas::create([
            'nama_kelas' => 'Mubtadi A',
            'ruangan' => 'R1 - Dalam Masjid',
            'kapasitas' => 20,
            'status' => 'Tersedia',
        ]);

        Jadwal::create([
            'kelas' => 'Mubtadi A',
            'mata_pelajaran' => 'Tahsin',
            'guru' => $guru->name,
            'hari' => Carbon::now()->locale('id')->isoFormat('dddd'),
            'waktu_mulai' => '00:00',
            'waktu_selesai' => '23:59',
        ]);

        $this->actingAs($guru)
            ->get('/guru/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Guru')
            ->assertSee('Total Mata Pelajaran')
            ->assertSee('Jadwal Hari ini')
            ->assertSee('MUBTADI A')
            ->assertSee('R1')
            ->assertSee('(Dalam Masjid)')
            ->assertSee('Tahsin')
            ->assertSee('Berlangsung');
    }

    public function test_jadwal_mengajar_shows_room_and_calculated_schedule_status(): void
    {
        $guru = User::factory()->create([
            'name' => 'Guru Contoh',
            'role' => 'guru',
            'status' => 'Aktif',
        ]);

        Kelas::create([
            'nama_kelas' => 'Mubtadi A',
            'ruangan' => 'R1 - Dalam Masjid',
            'kapasitas' => 20,
            'status' => 'Tersedia',
        ]);

        Jadwal::create([
            'kelas' => 'Mubtadi A',
            'mata_pelajaran' => 'Tahsin',
            'guru' => $guru->name,
            'hari' => Carbon::now()->locale('id')->isoFormat('dddd'),
            'waktu_mulai' => '00:00',
            'waktu_selesai' => '23:59',
        ]);

        $this->actingAs($guru)
            ->get('/guru/jadwal')
            ->assertOk()
            ->assertSee('Jadwal Mengajar')
            ->assertSee('Kelas dan Jadwal Mengajar')
            ->assertSee('MUBTADI A')
            ->assertSee('R1 (Dalam Masjid)')
            ->assertSee('Sedang Berlangsung')
            ->assertSee('class="active"', false);
    }

    public function test_jadwal_mengajar_menampilkan_jadwal_hari_ini_walau_pertemuan_terakhir_di_masa_lalu(): void
    {
        $this->travelTo(Carbon::parse('2026-12-14 10:00:00'));

        $guru = User::factory()->create([
            'name' => 'Guru Contoh',
            'role' => 'guru',
            'status' => 'Aktif',
        ]);

        Kelas::create([
            'nama_kelas' => 'Mubtadi B',
            'ruangan' => 'R2 - Luar Masjid',
            'kapasitas' => 20,
            'status' => 'Tersedia',
        ]);

        $jadwal = Jadwal::create([
            'kelas' => 'Mubtadi B',
            'mata_pelajaran' => 'Tafsir',
            'guru' => $guru->name,
            'hari' => 'Senin',
            'waktu_mulai' => '09:15',
            'waktu_selesai' => '10:45',
        ]);

        Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'pertemuan_ke' => 1,
            'tanggal' => '2026-11-30',
        ]);

        $this->actingAs($guru)
            ->get('/guru/jadwal')
            ->assertOk()
            ->assertSee('Senin, 14 Des 2026')
            ->assertSee('Sedang Berlangsung')
            ->assertDontSee('30 Nov 2026');
    }

    public function test_jadwal_mengajar_memakai_tanggal_berikutnya_bila_bukan_hari_ini(): void
    {
        $this->travelTo(Carbon::parse('2026-12-14 10:00:00'));

        $guru = User::factory()->create([
            'name' => 'Guru Contoh',
            'role' => 'guru',
            'status' => 'Aktif',
        ]);

        Kelas::create([
            'nama_kelas' => 'Mutawassit A',
            'ruangan' => 'R3 (Aula)',
            'kapasitas' => 20,
            'status' => 'Tersedia',
        ]);

        $jadwal = Jadwal::create([
            'kelas' => 'Mutawassit A',
            'mata_pelajaran' => 'Tafsir',
            'guru' => $guru->name,
            'hari' => 'Rabu',
            'waktu_mulai' => '07:30',
            'waktu_selesai' => '09:00',
        ]);

        Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'pertemuan_ke' => 1,
            'tanggal' => '2026-12-02',
        ]);

        $this->actingAs($guru)
            ->get('/guru/jadwal')
            ->assertOk()
            ->assertSee('Rabu, 16 Des 2026')
            ->assertSee('Belum Dimulai')
            ->assertDontSee('2 Des 2026');
    }
}
