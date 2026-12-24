<?php

namespace Tests\Feature\Admin;

use App\Models\AbsensiGuru;
use App\Models\Jadwal;
use App\Models\Pertemuan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * P1-1: halaman Absensi Guru tidak boleh menampilkan data dummy atau nilai
 * bawaan palsu. "Absen Hari Ini" hanya untuk jadwal hari ini dan dicek ganda
 * per jadwal.
 */
class AbsensiGuruTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        $this->travelBack();
        parent::tearDown();
    }

    private function admin(): User
    {
        return User::factory()->create([
            'name' => 'Admin Uji',
            'role' => 'admin',
            'status' => 'Aktif',
        ]);
    }

    private function guru(string $nama = 'Guru Uji'): User
    {
        return User::factory()->create([
            'name' => $nama,
            'role' => 'guru',
            'status' => 'Aktif',
        ]);
    }

    private function jadwal(
        User $guru,
        string $hari,
        string $mulai = '08:00',
        string $selesai = '09:00',
        string $kelas = 'Mubtadi A',
        string $mapel = 'Tahsin'
    ): Jadwal {
        return Jadwal::create([
            'kelas' => $kelas,
            'mata_pelajaran' => $mapel,
            'guru' => $guru->name,
            'hari' => $hari,
            'waktu_mulai' => $mulai,
            'waktu_selesai' => $selesai,
        ]);
    }

    private function hariIni(): string
    {
        return Carbon::now()->locale('id')->isoFormat('dddd');
    }

    private function hariLain(): string
    {
        $semuaHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $hariIni = $this->hariIni();

        return collect($semuaHari)->first(fn (string $hari) => $hari !== $hariIni);
    }

    private function waktuUji(): void
    {
        $this->travelTo(Carbon::parse('2026-12-10 08:00:00', 'Asia/Jakarta'));
    }

    private function pertemuan(Jadwal $jadwal, int $ke, string $tanggal): Pertemuan
    {
        return Pertemuan::create([
            'jadwal_id' => $jadwal->id,
            'tanggal' => $tanggal,
            'pertemuan_ke' => $ke,
        ]);
    }

    // ---------------------------------------------------------
    // Keadaan kosong & nilai bawaan
    // ---------------------------------------------------------

    public function test_halaman_kosong_tidak_menampilkan_riwayat_dummy(): void
    {
        $this->waktuUji();
        $admin = $this->admin();
        $guru = $this->guru('Guru Tanpa Data');

        $this->actingAs($admin)
            ->get('/admin/absensi-guru/'.$guru->id.'/detail')
            ->assertOk()
            ->assertSee('Belum ada riwayat absensi.')
            ->assertSee('Tidak Ada Jadwal Hari Ini')
            ->assertDontSee('6 Okt 2026')
            ->assertDontSee('200617724682')
            ->assertDontSee('Mutawassit A');
    }

    public function test_halaman_menampilkan_jadwal_asli_tanpa_default_palsu(): void
    {
        $this->waktuUji();
        $admin = $this->admin();
        $guru = $this->guru();

        $this->jadwal($guru, $this->hariLain(), '10:15', '11:30', 'Mubtadi B', 'Tahfiz');

        $this->actingAs($admin)
            ->get('/admin/absensi-guru/'.$guru->id.'/detail')
            ->assertOk()
            ->assertSee('Mubtadi B')
            ->assertSee('Tahfiz')
            ->assertSee('10.15 - 11.30')
            ->assertDontSee('200617724682')
            ->assertDontSee('Mutawassit A')
            ->assertDontSee('14.00');
    }

    public function test_daftar_guru_menampilkan_semua_jadwal_dan_atribut_filter_json(): void
    {
        $this->waktuUji();
        $admin = $this->admin();
        $guru = $this->guru('Guru Dua Jadwal');

        $this->jadwal($guru, 'Senin', '08:00', '09:00', 'Mubtadi A', 'Tahsin');
        $this->jadwal($guru, 'Selasa', '10:15', '11:30', 'Mubtadi B', 'Tahfiz');
        $this->guru('Guru Tanpa Jadwal');

        $this->actingAs($admin)
            ->get('/admin/absensi-guru')
            ->assertOk()
            ->assertSee('Guru Dua Jadwal')
            ->assertSee('Guru Tanpa Jadwal')
            ->assertSee('Mubtadi A')
            ->assertSee('Mubtadi B')
            ->assertSee('Tahsin')
            ->assertSee('Tahfiz')
            ->assertSee('Senin')
            ->assertSee('Selasa')
            ->assertSee('08.00 - 09.00')
            ->assertSee('10.15 - 11.30')
            ->assertSee('Belum ada jadwal')
            ->assertSee('data-kelas="[&quot;Mubtadi A&quot;,&quot;Mubtadi B&quot;]"', false)
            ->assertSee('data-mapel="[&quot;Tahsin&quot;,&quot;Tahfiz&quot;]"', false)
            ->assertSee('data-hari="[&quot;Senin&quot;,&quot;Selasa&quot;]"', false)
            ->assertSee('data-kelas="[]"', false);
    }

    public function test_detail_menampilkan_semua_pertemuan_dengan_status_kehadiran(): void
    {
        $this->waktuUji();
        $admin = $this->admin();
        $guru = $this->guru('Guru Banyak Jadwal');

        $jadwalA = $this->jadwal($guru, 'Kamis', '08:00', '09:00', 'Mubtadi A', 'Tahsin');
        $jadwalB = $this->jadwal($guru, 'Jumat', '10:15', '11:30', 'Mubtadi B', 'Tahfiz');

        $this->pertemuan($jadwalA, 1, '2026-12-03');
        $this->pertemuan($jadwalA, 2, '2026-12-08');
        $this->pertemuan($jadwalB, 5, '2026-12-09');
        $this->pertemuan($jadwalB, 7, '2026-12-11');

        AbsensiGuru::create([
            'user_id' => $guru->id,
            'jadwal_id' => $jadwalA->id,
            'tanggal' => '2026-12-03',
            'status' => 'Hadir',
        ]);
        AbsensiGuru::create([
            'user_id' => $guru->id,
            'jadwal_id' => $jadwalB->id,
            'tanggal' => '2026-12-09',
            'status' => 'Sakit',
        ]);

        $this->actingAs($admin)
            ->get('/admin/absensi-guru/'.$guru->id.'/detail')
            ->assertOk()
            ->assertDontSee('<td>4</td>', false)
            ->assertSee('08.00 - 09.00')
            ->assertSee('10.15 - 11.30')
            ->assertSee('11 Des 2026')
            ->assertSee('9 Des 2026')
            ->assertSee('8 Des 2026')
            ->assertSee('3 Des 2026')
            ->assertSee('data-status="Belum Absen"', false)
            ->assertSee('data-status="Tidak Hadir"', false)
            ->assertSee('data-status="Hadir"', false)
            ->assertSeeInOrder([
                '<td>7</td>',
                '<span class="badge-belum">Belum Absen</span>',
                '<td>5</td>',
                '<span class="badge-tidak">Tidak Hadir</span>',
                '<td>2</td>',
                '<span class="badge-tidak">Tidak Hadir</span>',
                '<td>1</td>',
                '<span class="badge-hadir">Hadir</span>',
            ], false);
    }

    // ---------------------------------------------------------
    // Absen Hari Ini
    // ---------------------------------------------------------

    public function test_absen_hari_ini_ditolak_bila_tidak_ada_jadwal_hari_ini(): void
    {
        $this->waktuUji();
        $admin = $this->admin();
        $guru = $this->guru();

        $this->jadwal($guru, $this->hariLain());

        $this->actingAs($admin)
            ->post('/admin/absensi-guru/'.$guru->id.'/absen')
            ->assertSessionHas('error');

        $this->assertDatabaseCount('absensi_gurus', 0);
    }

    public function test_absen_hari_ini_mencatat_jadwal_hari_ini(): void
    {
        $this->waktuUji();
        $admin = $this->admin();
        $guru = $this->guru();
        $jadwal = $this->jadwal($guru, $this->hariIni());

        $this->actingAs($admin)
            ->post('/admin/absensi-guru/'.$guru->id.'/absen')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('absensi_gurus', [
            'user_id' => $guru->id,
            'jadwal_id' => $jadwal->id,
            'tanggal' => '2026-12-10',
            'status' => 'Hadir',
        ]);
    }

    public function test_absen_hari_ini_dicek_ganda_per_jadwal(): void
    {
        $this->waktuUji();
        $admin = $this->admin();
        $guru = $this->guru();

        $jadwalA = $this->jadwal($guru, $this->hariIni(), '08:00', '09:00', 'Mubtadi A');
        $jadwalB = $this->jadwal($guru, $this->hariIni(), '09:00', '10:00', 'Mubtadi B');

        // Jadwal B sudah diabsen hari ini, jadwal A belum.
        AbsensiGuru::create([
            'user_id' => $guru->id,
            'jadwal_id' => $jadwalB->id,
            'tanggal' => '2026-12-10',
            'status' => 'Hadir',
        ]);

        $this->actingAs($admin)
            ->post('/admin/absensi-guru/'.$guru->id.'/absen')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('absensi_gurus', [
            'user_id' => $guru->id,
            'jadwal_id' => $jadwalA->id,
            'tanggal' => '2026-12-10',
        ]);
        $this->assertDatabaseCount('absensi_gurus', 2);

        // Semua jadwal hari ini sudah diabsen -> ditolak, tidak menambah baris.
        $this->actingAs($admin)
            ->post('/admin/absensi-guru/'.$guru->id.'/absen')
            ->assertSessionHas('error');

        $this->assertDatabaseCount('absensi_gurus', 2);
    }

    public function test_tombol_absen_berubah_setelah_sudah_absen(): void
    {
        $this->waktuUji();
        $admin = $this->admin();
        $guru = $this->guru();
        $jadwal = $this->jadwal($guru, $this->hariIni());

        $this->actingAs($admin)
            ->get('/admin/absensi-guru/'.$guru->id.'/detail')
            ->assertOk()
            ->assertSee('Absen Hari Ini')
            ->assertSee('/admin/absensi-guru/'.$guru->id.'/absen', false);

        AbsensiGuru::create([
            'user_id' => $guru->id,
            'jadwal_id' => $jadwal->id,
            'tanggal' => '2026-12-10',
            'status' => 'Hadir',
        ]);

        $this->actingAs($admin)
            ->get('/admin/absensi-guru/'.$guru->id.'/detail')
            ->assertOk()
            ->assertSee('Sudah Absen Hari Ini')
            ->assertDontSee('/admin/absensi-guru/'.$guru->id.'/absen', false);
    }

    // ---------------------------------------------------------
    // Store (pertahanan tambahan)
    // ---------------------------------------------------------

    public function test_store_menolak_jadwal_bukan_milik_guru(): void
    {
        $this->waktuUji();
        $admin = $this->admin();
        $guru = $this->guru('Guru A');
        $guruLain = $this->guru('Guru B');
        $jadwal = $this->jadwal($guruLain, $this->hariIni());

        $this->actingAs($admin)
            ->post('/admin/absensi-guru', [
                'user_id' => $guru->id,
                'jadwal_id' => $jadwal->id,
                'status' => 'Hadir',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('absensi_gurus', 0);
    }

    public function test_store_menolak_jadwal_bukan_hari_ini(): void
    {
        $this->waktuUji();
        $admin = $this->admin();
        $guru = $this->guru();
        $jadwal = $this->jadwal($guru, $this->hariLain());

        $this->actingAs($admin)
            ->post('/admin/absensi-guru', [
                'user_id' => $guru->id,
                'jadwal_id' => $jadwal->id,
                'status' => 'Hadir',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('absensi_gurus', 0);
    }
}
