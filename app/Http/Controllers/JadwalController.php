<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\MataPelajaran;
use App\Models\User;
use App\Models\Pertemuan;
use Carbon\Carbon;

class JadwalController extends Controller
{
    private const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public function index()
    {
        $kelas = Kelas::all();

        foreach ($kelas as $k) {
            $k->jumlah_pertemuan = Jadwal::where('kelas', $k->nama_kelas)->count();
        }

        return view('admin.jadwal', compact('kelas'));
    }

    public function create($id)
    {
        $kelas = Kelas::findOrFail($id);
        $jadwals = Jadwal::where('kelas', $kelas->nama_kelas)->get();
        $mapels = MataPelajaran::all();
        $gurus = User::where('role', 'guru')->get();

        return view('admin.atur_jadwal', compact('kelas', 'jadwals', 'mapels', 'gurus'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateJadwal($request);

        Jadwal::create($validated);

        $kelas = Kelas::where('nama_kelas', $validated['kelas'])->firstOrFail();

        return redirect('/admin/jadwal/' . $kelas->id . '/atur')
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
        Jadwal::findOrFail($id)->delete();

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

        $jadwals = Jadwal::where('kelas', $kelas->nama_kelas)->get();

        if ($jadwals->isEmpty()) {
            return back()->with('error', 'Belum ada jadwal untuk kelas ini.');
        }

        $tglMulai = Carbon::parse($request->tgl_mulai)->startOfDay();
        $tglSelesai = Carbon::parse($request->tgl_selesai)->startOfDay();
        $jumlahPertemuan = (int) $request->jumlah_pertemuan;

        try {
            DB::transaction(function () use ($jadwals, $tglMulai, $tglSelesai, $jumlahPertemuan) {
                foreach ($jadwals as $jadwal) {
                    $hariJadwal = strtolower(trim($jadwal->hari));

                    $tanggal = $tglMulai->copy();
                    $count = 0;

                    while ($tanggal->lte($tglSelesai) && $count < $jumlahPertemuan) {

                        $hariTanggal = strtolower($tanggal->copy()->locale('id')->isoFormat('dddd'));

                        if ($hariTanggal === $hariJadwal) {
                            $count++;

                            Pertemuan::updateOrCreate(
                                [
                                    'jadwal_id' => $jadwal->id,
                                    'pertemuan_ke' => $count,
                                ],
                                [
                                    'tanggal' => $tanggal->toDateString(),
                                ]
                            );
                        }

                        $tanggal->addDay();
                    }

                    if ($count < $jumlahPertemuan) {
                        throw new \RuntimeException(
                            'Rentang tanggal tidak cukup untuk menghasilkan seluruh pertemuan pada jadwal ' . $jadwal->hari . '.'
                        );
                    }
                }
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect('/admin/jadwal/' . $id . '/daftar-pertemuan')
            ->with('success', 'Jadwal pertemuan berhasil di-generate!');
    }

    public function daftarPertemuan($id)
    {
        $kelas = Kelas::findOrFail($id);

        $jadwals = Jadwal::where('kelas', $kelas->nama_kelas)->get();

        $pertemuans = Pertemuan::whereIn('jadwal_id', $jadwals->pluck('id'))
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('admin.daftar_pertemuan', compact('kelas', 'pertemuans', 'jadwals'));
    }
}
