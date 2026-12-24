<?php

namespace App\Http\Controllers;

use App\Models\AbsensiGuru;
use App\Models\AbsensiSantri;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Pertemuan;
use App\Models\Santri;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class JadwalController extends Controller
{
    private const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public function index(Request $request)
    {
        $q = $request->query('q');
        $mapel = $request->query('mapel');

        $query = Kelas::query();

        if ($q) {
            $query->where('nama_kelas', 'like', '%'.$q.'%');
        }

        if ($mapel) {
            $query->whereIn('nama_kelas', Jadwal::where('mata_pelajaran', $mapel)->select('kelas'));
        }

        $kelas = $query->get();

        $ringkasanJadwal = Jadwal::query()
            ->get(['kelas', 'mata_pelajaran', 'guru'])
            ->groupBy('kelas');

        foreach ($kelas as $k) {
            $k->jumlah_santri = Santri::where('kelas', $k->nama_kelas)->count();
            $jadwalIds = Jadwal::where('kelas', $k->nama_kelas)->pluck('id');
            $k->jumlah_pertemuan = Pertemuan::whereIn('jadwal_id', $jadwalIds)->count();

            $jadwalKelas = $ringkasanJadwal->get($k->nama_kelas);
            $k->mata_pelajaran = $jadwalKelas?->pluck('mata_pelajaran')->filter()->unique()->implode(', ') ?: '-';
            $k->guru = $jadwalKelas?->pluck('guru')->filter()->unique()->implode(', ') ?: '-';
        }

        $mapelList = MataPelajaran::orderBy('nama')->pluck('nama');

        return view('admin.jadwal', compact('kelas', 'mapelList'));
    }

    public function create($id)
    {
        $kelas = Kelas::findOrFail($id);

        $jadwals = Jadwal::whereRaw('LOWER(TRIM(kelas)) = ?', [strtolower(trim($kelas->nama_kelas))])->get();

        $mapels = MataPelajaran::all();
        $gurus = User::where('role', 'guru')->get();

        return view('admin.atur_jadwal', compact('kelas', 'jadwals', 'mapels', 'gurus'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateJadwal($request);

        Jadwal::create($validated);

        $kelas = Kelas::where('nama_kelas', $validated['kelas'])->firstOrFail();

        return redirect('/admin/jadwal/'.$kelas->id.'/atur')
            ->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);

        return response()->json($jadwal);
    }

    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        $validated = $this->validateJadwal($request, $jadwal->id, $jadwal->kelas);

        $riwayat = $this->hitungRiwayatJadwal($jadwal->id);

        if ($this->punyaAbsensiAtauNilai($riwayat)) {
            $fieldBerubah = [];

            if ($validated['hari'] !== $jadwal->hari) {
                $fieldBerubah[] = 'hari';
            }

            if ($validated['mata_pelajaran'] !== $jadwal->mata_pelajaran) {
                $fieldBerubah[] = 'mata pelajaran';
            }

            if ($validated['guru'] !== $jadwal->guru) {
                $fieldBerubah[] = 'guru';
            }

            // Kelas sudah selalu dikunci oleh validateJadwal(), tetapi tetap
            // dicatat agar pesan konsisten bila aturan itu berubah.
            if ($validated['kelas'] !== $jadwal->kelas) {
                $fieldBerubah[] = 'kelas';
            }

            if (! empty($fieldBerubah)) {
                return back()->with(
                    'error',
                    'Jadwal '.$jadwal->mata_pelajaran.' ('.$jadwal->hari.') sudah memiliki '
                    .$this->ringkasanRiwayat($riwayat).'. Perubahan pada '
                    .implode(', ', $fieldBerubah).' tidak diizinkan agar riwayat absensi dan nilai '
                    .'tidak berubah. Perubahan waktu masih diperbolehkan.'
                );
            }
        }

        $jadwal->update($validated);

        return back()->with('success', 'Jadwal berhasil diupdate!');
    }

    /**
     * Validasi data jadwal dan pastikan tidak ada bentrok guru, kelas, atau ruangan.
     */
    private function validateJadwal(Request $request, ?int $ignoreId = null, ?string $fixedKelas = null): array
    {
        $validated = $request->validate([
            'kelas' => ['required', 'string', Rule::exists('kelas', 'nama_kelas')],
            'mata_pelajaran' => ['required', 'string', Rule::exists('mata_pelajarans', 'nama')],
            'guru' => ['required', 'string', function ($attribute, $value, $fail) {
                $guru = User::where('name', $value)
                    ->where('role', 'guru')
                    ->where('status', 'Aktif')
                    ->first();

                if ($guru) {
                    return;
                }

                $guruTerdaftar = User::where('name', $value)
                    ->where('role', 'guru')
                    ->exists();

                $fail($guruTerdaftar
                    ? 'Guru "'.$value.'" tidak aktif sehingga tidak dapat dijadwalkan.'
                    : 'Guru "'.$value.'" tidak terdaftar sebagai guru.');
            }],
            'hari' => ['required', Rule::in(self::HARI)],
            'waktu_mulai' => ['required', 'date_format:H:i'],
            'waktu_selesai' => ['required', 'date_format:H:i', 'after:waktu_mulai'],
        ], [
            'kelas.required' => 'Kelas wajib dipilih.',
            'kelas.exists' => 'Kelas yang dipilih tidak terdaftar.',
            'mata_pelajaran.required' => 'Mata pelajaran wajib dipilih.',
            'mata_pelajaran.exists' => 'Mata pelajaran yang dipilih tidak terdaftar.',
            'guru.required' => 'Guru wajib dipilih.',
            'hari.required' => 'Hari wajib dipilih.',
            'hari.in' => 'Hari yang dipilih tidak valid.',
            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'waktu_mulai.date_format' => 'Format waktu mulai harus HH:MM.',
            'waktu_selesai.required' => 'Waktu selesai wajib diisi.',
            'waktu_selesai.date_format' => 'Format waktu selesai harus HH:MM.',
            'waktu_selesai.after' => 'Waktu selesai harus setelah waktu mulai.',
        ]);

        // Kelas jadwal tidak diubah dari halaman edit; gunakan kelas tersimpan sebagai acuan.
        if ($fixedKelas !== null) {
            if ($validated['kelas'] !== $fixedKelas) {
                throw ValidationException::withMessages([
                    'kelas' => 'Kelas jadwal tidak dapat diubah dari halaman edit.',
                ]);
            }

            $validated['kelas'] = $fixedKelas;
        }

        $this->ensureNoScheduleConflict($validated, $ignoreId);

        return $validated;
    }

    /**
     * Cari jadwal bentrok berdasarkan hari dan rentang waktu, bukan hanya jam mulai.
     */
    private function ensureNoScheduleConflict(array $validated, ?int $ignoreId): void
    {
        $hari = $validated['hari'];
        $mulai = Carbon::parse($validated['waktu_mulai']);
        $selesai = Carbon::parse($validated['waktu_selesai']);

        $guruConflict = $this->findConflict(
            Jadwal::where('hari', $hari)->where('guru', $validated['guru']),
            $ignoreId,
            $mulai,
            $selesai
        );

        $kelasConflict = $this->findConflict(
            Jadwal::where('hari', $hari)->where('kelas', $validated['kelas']),
            $ignoreId,
            $mulai,
            $selesai
        );

        $ruangan = Kelas::where('nama_kelas', $validated['kelas'])->value('ruangan');
        $ruanganConflict = null;

        if ($ruangan) {
            $kelasSatuRuangan = Kelas::where('ruangan', $ruangan)->pluck('nama_kelas');

            $ruanganConflict = $this->findConflict(
                Jadwal::where('hari', $hari)
                    ->whereIn('kelas', $kelasSatuRuangan)
                    ->where('kelas', '!=', $validated['kelas']),
                $ignoreId,
                $mulai,
                $selesai
            );
        }

        $errors = [];

        if ($guruConflict) {
            $errors['guru'][] = 'Guru "'.$validated['guru'].'" sudah memiliki jadwal lain pada hari '
                .$hari.' pukul '.$this->formatTime($guruConflict->waktu_mulai).' - '
                .$this->formatTime($guruConflict->waktu_selesai)
                .' (kelas '.$guruConflict->kelas.').';
        }

        if ($kelasConflict) {
            $errors['kelas'][] = 'Kelas "'.$validated['kelas'].'" sudah memiliki jadwal lain pada hari '
                .$hari.' pukul '.$this->formatTime($kelasConflict->waktu_mulai).' - '
                .$this->formatTime($kelasConflict->waktu_selesai).'.';
        }

        if ($ruanganConflict) {
            $errors['waktu_mulai'][] = 'Ruangan "'.$ruangan.'" sudah digunakan oleh kelas '
                .'"'.$ruanganConflict->kelas.'" pada hari '.$hari.' pukul '
                .$this->formatTime($ruanganConflict->waktu_mulai).' - '
                .$this->formatTime($ruanganConflict->waktu_selesai).'.';
        }

        if (! empty($errors)) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function findConflict(Builder $query, ?int $ignoreId, Carbon $mulai, Carbon $selesai): ?Jadwal
    {
        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->get()->first(function (Jadwal $jadwal) use ($mulai, $selesai) {
            $lainMulai = Carbon::parse($jadwal->waktu_mulai);
            $lainSelesai = Carbon::parse($jadwal->waktu_selesai);

            return $mulai->lt($lainSelesai) && $lainMulai->lt($selesai);
        });
    }

    private function formatTime(string $waktu): string
    {
        return Carbon::parse($waktu)->format('H:i');
    }

    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);

        $riwayat = $this->hitungRiwayatJadwal($jadwal->id);

        if (array_sum($riwayat) > 0) {
            return back()->with(
                'error',
                'Jadwal '.$jadwal->mata_pelajaran.' ('.$jadwal->hari.') tidak dapat dihapus karena sudah memiliki '
                .$this->ringkasanRiwayat($riwayat).'. Riwayat tersebut harus dipertahankan agar absensi dan nilai tidak hilang.'
            );
        }

        $jadwal->delete();

        return back()->with('success', 'Jadwal berhasil dihapus!');
    }

    public function generatePertemuan(Request $request, $id)
    {
        $request->validate([
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'jumlah_pertemuan' => 'required|integer|min:1',
        ]);

        $kelas = Kelas::findOrFail($id);

        $jadwals = Jadwal::whereRaw('LOWER(TRIM(kelas)) = ?', [strtolower(trim($kelas->nama_kelas))])->get();

        if ($jadwals->isEmpty()) {
            return back()->with('error', 'Belum ada jadwal untuk kelas ini.');
        }

        $tglMulai = Carbon::parse($request->tgl_mulai)->startOfDay();
        $tglSelesai = Carbon::parse($request->tgl_selesai)->startOfDay();
        $jumlahPertemuan = (int) $request->jumlah_pertemuan;

        try {
            DB::transaction(function () use ($jadwals, $tglMulai, $tglSelesai, $jumlahPertemuan) {
                $rencana = [];

                /*
                 * Susun seluruh perubahan lebih dulu. Dengan begitu, satu
                 * pertemuan terpakai yang bentrok membatalkan semua perubahan
                 * tanpa menyisakan baris parsial.
                 */
                foreach ($jadwals as $jadwal) {
                    $tanggalTarget = $this->tanggalPertemuan(
                        $jadwal,
                        $tglMulai,
                        $tglSelesai,
                        $jumlahPertemuan
                    );

                    if (count($tanggalTarget) < $jumlahPertemuan) {
                        throw new \RuntimeException(
                            'Rentang tanggal tidak cukup untuk menghasilkan seluruh pertemuan pada jadwal '
                            .$jadwal->hari.'.'
                        );
                    }

                    $pertemuanLama = Pertemuan::where('jadwal_id', $jadwal->id)
                        ->get()
                        ->keyBy(fn (Pertemuan $pertemuan) => (int) $pertemuan->pertemuan_ke);

                    foreach ($pertemuanLama as $ke => $pertemuan) {
                        if ($ke > $jumlahPertemuan) {
                            if ($this->pertemuanTerpakai($pertemuan)) {
                                throw new \RuntimeException(
                                    'Generate dibatalkan: pertemuan ke-'.$ke.' pada jadwal '.$jadwal->hari
                                    .' sudah memiliki absensi atau subbab, sehingga tidak boleh dihapus.'
                                );
                            }

                            $rencana[] = ['hapus', $pertemuan];

                            continue;
                        }

                        $tanggalBaru = $tanggalTarget[$ke - 1];
                        $tanggalLama = Carbon::parse($pertemuan->tanggal)->toDateString();

                        if ($tanggalLama !== $tanggalBaru) {
                            if ($this->pertemuanTerpakai($pertemuan)) {
                                throw new \RuntimeException(
                                    'Generate dibatalkan: tanggal pertemuan ke-'.$ke.' pada jadwal '
                                    .$jadwal->hari.' sudah memiliki absensi atau subbab, '
                                    .'sehingga tanggalnya tidak boleh berubah.'
                                );
                            }

                            $rencana[] = ['ubah', $pertemuan, $tanggalBaru];
                        }
                    }

                    for ($ke = 1; $ke <= $jumlahPertemuan; $ke++) {
                        if (! $pertemuanLama->has($ke)) {
                            $rencana[] = ['buat', $jadwal->id, $ke, $tanggalTarget[$ke - 1]];
                        }
                    }
                }

                foreach ($rencana as $aksi) {
                    if ($aksi[0] === 'hapus') {
                        $aksi[1]->delete();
                    } elseif ($aksi[0] === 'ubah') {
                        $aksi[1]->update(['tanggal' => $aksi[2]]);
                    } else {
                        Pertemuan::create([
                            'jadwal_id' => $aksi[1],
                            'pertemuan_ke' => $aksi[2],
                            'tanggal' => $aksi[3],
                        ]);
                    }
                }
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect('/admin/jadwal/'.$id.'/daftar-pertemuan')
            ->with('success', 'Jadwal pertemuan berhasil di-generate!');
    }

    /**
     * Hitung seluruh data yang bergantung pada jadwal. Data ini ikut
     * terhapus melalui foreign key cascade, sehingga harus dijaga.
     */
    private function hitungRiwayatJadwal(int $jadwalId): array
    {
        return [
            'absensi_santri' => AbsensiSantri::whereHas('pertemuan', function ($query) use ($jadwalId) {
                $query->where('jadwal_id', $jadwalId);
            })->count(),
            'nilai' => Nilai::where('jadwal_id', $jadwalId)->count(),
            'absensi_guru' => AbsensiGuru::where('jadwal_id', $jadwalId)->count(),
            'subbab' => Pertemuan::where('jadwal_id', $jadwalId)
                ->whereNotNull('sub_materi')
                ->where('sub_materi', '!=', '')
                ->count(),
        ];
    }

    private function punyaAbsensiAtauNilai(array $riwayat): bool
    {
        return $riwayat['absensi_santri'] > 0
            || $riwayat['nilai'] > 0
            || $riwayat['absensi_guru'] > 0;
    }

    private function ringkasanRiwayat(array $riwayat): string
    {
        $bagian = [];

        if ($riwayat['absensi_santri'] > 0) {
            $bagian[] = $riwayat['absensi_santri'].' absensi santri';
        }

        if ($riwayat['nilai'] > 0) {
            $bagian[] = $riwayat['nilai'].' nilai';
        }

        if ($riwayat['absensi_guru'] > 0) {
            $bagian[] = $riwayat['absensi_guru'].' absensi guru';
        }

        if ($riwayat['subbab'] > 0) {
            $bagian[] = $riwayat['subbab'].' subbab pertemuan';
        }

        return implode(', ', $bagian);
    }

    /**
     * Daftar tanggal pertemuan untuk satu jadwal, diurutkan berdasarkan
     * pertemuan_ke. Panjang array bisa kurang dari $jumlah jika rentang
     * tanggal tidak mencukupi.
     */
    private function tanggalPertemuan(
        Jadwal $jadwal,
        Carbon $mulai,
        Carbon $selesai,
        int $jumlah
    ): array {
        $hariJadwal = strtolower(trim($jadwal->hari));
        $tanggal = $mulai->copy();
        $hasil = [];

        while ($tanggal->lte($selesai) && count($hasil) < $jumlah) {
            $hariTanggal = strtolower($tanggal->copy()->locale('id')->isoFormat('dddd'));

            if ($hariTanggal === $hariJadwal) {
                $hasil[] = $tanggal->toDateString();
            }

            $tanggal->addDay();
        }

        return $hasil;
    }

    private function pertemuanTerpakai(Pertemuan $pertemuan): bool
    {
        if (trim((string) $pertemuan->sub_materi) !== '') {
            return true;
        }

        return AbsensiSantri::where('pertemuan_id', $pertemuan->id)->exists();
    }

    public function daftarPertemuan($id)
    {
        $kelas = Kelas::findOrFail($id);

        $jadwals = Jadwal::whereRaw('LOWER(TRIM(kelas)) = ?', [strtolower(trim($kelas->nama_kelas))])->get();

        $pertemuans = Pertemuan::whereIn('jadwal_id', $jadwals->pluck('id'))
            ->orderBy('tanggal', 'asc')
            ->get();

        $periodeMulai = $pertemuans->min('tanggal');
        $periodeSelesai = $pertemuans->max('tanggal');
        $jumlahPertemuan = $pertemuans->count();
        $sisaPertemuan = $pertemuans
            ->filter(fn (Pertemuan $pertemuan) => Carbon::parse($pertemuan->tanggal)->gte(Carbon::today()))
            ->count();

        return view('admin.daftar_pertemuan', compact(
            'kelas',
            'pertemuans',
            'jadwals',
            'periodeMulai',
            'periodeSelesai',
            'jumlahPertemuan',
            'sisaPertemuan'
        ));
    }
}
