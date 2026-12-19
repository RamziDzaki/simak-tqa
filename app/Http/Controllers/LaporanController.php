<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Pertemuan;
use App\Models\Santri;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function nilai(Request $request): View
    {
        $filters = $this->validateNilaiFilters($request);
        $tahun = $filters['tahun'] ?? 'Semua';
        $semester = $filters['semester'] ?? 'Semua';
        $selectedKelas = $filters['kelas'] ?? 'Semua';
        $cari = $filters['cari'] ?? '';

        $kelasList = $this->ambilKelasDenganNilai($tahun, $semester);

        if ($selectedKelas !== 'Semua') {
            $kelasList = $kelasList->where('nama_kelas', $selectedKelas)->values();
        }

        if ($cari !== '') {
            $kelasList = $kelasList
                ->filter(fn (Kelas $kelas): bool => stripos($kelas->nama_kelas, $cari) !== false)
                ->values();
        }

        return view('admin.nilai_pilih_kelas', [
            'kelasList' => $kelasList,
            'kelasOptions' => Kelas::query()->orderBy('nama_kelas')->pluck('nama_kelas'),
            'selectedKelas' => $selectedKelas,
            'tahun' => $tahun,
            'semester' => $semester,
            'yearOptions' => $this->tahunNilaiOptions(),
            'cari' => $cari,
        ]);
    }

    public function detailNilai(Request $request, Kelas $kelas): View|RedirectResponse
    {
        $filters = $this->validateNilaiFilters($request);
        $selectedKelasName = $filters['kelas'] ?? $kelas->nama_kelas;

        if ($selectedKelasName !== $kelas->nama_kelas) {
            $selectedKelas = Kelas::query()->where('nama_kelas', $selectedKelasName)->firstOrFail();
            $query = array_filter([
                'mata_pelajaran' => $filters['mata_pelajaran'] ?? null,
                'tahun' => $filters['tahun'] ?? null,
                'semester' => $filters['semester'] ?? null,
            ], fn ($value): bool => $value !== null && $value !== '');

            return redirect()->route('admin.nilai.detail', ['kelas' => $selectedKelas->id] + $query);
        }

        $tahun = $filters['tahun'] ?? 'Semua';
        $semester = $filters['semester'] ?? 'Semua';
        $selectedMapel = $filters['mata_pelajaran'] ?? 'Semua';
        $santris = $this->ambilNilaiSantri($kelas->nama_kelas, null, $tahun, $semester);
        $mapelOptions = $this->mapelNilaiOptions($tahun, $semester);

        if ($selectedMapel !== 'Semua' && ! $mapelOptions->contains($selectedMapel)) {
            $mapelOptions->prepend($selectedMapel);
        }

        return view('admin.nilai', [
            'santris' => $santris,
            'kelas' => $kelas->nama_kelas,
            'kelasId' => $kelas->id,
            'kelasOptions' => Kelas::query()->orderBy('nama_kelas')->pluck('nama_kelas'),
            'mapelOptions' => $mapelOptions,
            'selectedKelas' => $kelas->nama_kelas,
            'selectedMapel' => $selectedMapel,
            'tahun' => $tahun,
            'semester' => $semester,
            'yearOptions' => $this->tahunNilaiOptions(),
        ]);
    }

    // Export Nilai Santri ke CSV (bisa dibuka di Excel)
    public function exportNilai(Request $request): StreamedResponse
    {
        $filters = $this->validateNilaiFilters($request);
        $kelas = ($filters['kelas'] ?? 'Semua') === 'Semua' ? null : $filters['kelas'];
        $mapel = ($filters['mata_pelajaran'] ?? 'Semua') === 'Semua' ? null : $filters['mata_pelajaran'];
        $tahun = $filters['tahun'] ?? 'Semua';
        $semester = $filters['semester'] ?? 'Semua';

        $santris = $this->ambilNilaiSantri($kelas, $mapel, $tahun, $semester);

        // Kumpulkan semua nama mata pelajaran untuk dijadikan kolom
        $daftarMapel = $santris
            ->flatMap(fn ($s) => $s->nilais->map(fn ($n) => $n->jadwal->mata_pelajaran ?? '-'))
            ->unique()
            ->sort()
            ->values();

        $namaFile = 'nilai-santri-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($santris, $daftarMapel) {
            $out = fopen('php://output', 'w');

            // BOM supaya Excel membaca UTF-8 dengan benar
            fwrite($out, "\xEF\xBB\xBF");

            // Pemisah titik koma supaya langsung rapi di Excel versi Indonesia
            fputcsv($out, array_merge(['No', 'Nama Santri', 'Kelas'], $daftarMapel->all()), ';');

            foreach ($santris as $index => $s) {
                $baris = [$index + 1, $s->nama, $s->kelas];

                foreach ($daftarMapel as $namaMapel) {
                    $nilai = $s->nilais
                        ->filter(fn ($n) => ($n->jadwal->mata_pelajaran ?? '-') === $namaMapel)
                        ->pluck('nilai')
                        ->implode(', ');

                    $baris[] = $nilai;
                }

                fputcsv($out, $baris, ';');
            }

            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // Cetak rekap kehadiran santri (A4 portrait)
    public function cetakAbsensiSantri(Request $request)
    {
        $kelas = $request->query('kelas');
        $mapel = $request->query('mata_pelajaran');

        $santris = $this->ambilAbsensiSantri($kelas, $mapel)
            ->sortBy(fn ($s) => $s->kelas.'|'.$s->nama)
            ->values();

        $rekap = $santris->map(function ($santri) {
            $hadir = $santri->absensiSantri->where('status', 'Hadir')->count();
            $izin = $santri->absensiSantri->where('status', 'Izin')->count();
            $sakit = $santri->absensiSantri->where('status', 'Sakit')->count();
            $alfa = $santri->absensiSantri->where('status', 'Alfa')->count();
            $total = $hadir + $izin + $sakit + $alfa;

            return [
                'nama' => $santri->nama,
                'kelas' => $santri->kelas,
                'status_santri' => $santri->status,
                'hadir' => $hadir,
                'izin' => $izin,
                'sakit' => $sakit,
                'alfa' => $alfa,
                'total' => $total,
                'persen' => $total > 0 ? ($hadir / $total) * 100 : 0,
            ];
        });

        $ringkasan = [
            'Hadir' => $rekap->sum('hadir'),
            'Izin' => $rekap->sum('izin'),
            'Sakit' => $rekap->sum('sakit'),
            'Alfa' => $rekap->sum('alfa'),
            'Total' => $rekap->sum('total'),
            'Nonaktif' => $rekap->where('status_santri', 'Nonaktif')->count(),
        ];
        $ringkasan['Persen'] = $ringkasan['Total'] > 0
            ? ($ringkasan['Hadir'] / $ringkasan['Total']) * 100
            : 0;

        return view('admin.cetak_absensi_santri', [
            'rekap' => $rekap,
            'ringkasan' => $ringkasan,
            'kelas' => $kelas,
            'mapel' => $mapel,
            'kembaliUrl' => $this->urlKembali('/admin/absensi-santri', $request),
        ]);
    }

    // Cetak nilai santri (A4 landscape)
    public function cetakNilai(Request $request): View
    {
        $filters = $this->validateNilaiFilters($request);
        $kelas = ($filters['kelas'] ?? 'Semua') === 'Semua' ? null : $filters['kelas'];
        $mapel = ($filters['mata_pelajaran'] ?? 'Semua') === 'Semua' ? null : $filters['mata_pelajaran'];
        $tahun = $filters['tahun'] ?? 'Semua';
        $semester = $filters['semester'] ?? 'Semua';

        $santris = $this->ambilNilaiSantri($kelas, $mapel, $tahun, $semester)
            ->sortBy(fn ($s) => $s->kelas.'|'.$s->nama)
            ->values();

        $daftarMapel = $mapel
            ? collect([$mapel])
            : $santris
                ->flatMap(fn ($santri) => $santri->nilais->map(fn ($nilai) => $nilai->jadwal->mata_pelajaran ?? null))
                ->filter()
                ->unique()
                ->sort()
                ->values();

        $rekap = $santris->map(function ($santri) use ($daftarMapel) {
            $nilaiPerMapel = [];

            foreach ($daftarMapel as $namaMapel) {
                $nilai = $santri->nilais
                    ->filter(fn ($n) => ($n->jadwal->mata_pelajaran ?? null) === $namaMapel)
                    ->pluck('nilai')
                    ->filter(fn ($v) => $v !== null);

                $nilaiPerMapel[$namaMapel] = $nilai->isEmpty() ? '-' : $nilai->implode(', ');
            }

            $semuaNilai = $santri->nilais->pluck('nilai')->filter(fn ($v) => $v !== null);

            return [
                'nama' => $santri->nama,
                'kelas' => $santri->kelas,
                'status_santri' => $santri->status,
                'nilai' => $nilaiPerMapel,
                'rata' => $semuaNilai->isEmpty() ? null : $semuaNilai->avg(),
            ];
        });

        $kelasId = $kelas
            ? Kelas::query()->where('nama_kelas', $kelas)->value('id')
            : null;

        return view('admin.cetak_nilai', [
            'rekap' => $rekap,
            'daftarMapel' => $daftarMapel,
            'kelas' => $kelas,
            'mapel' => $mapel,
            'tahun' => $tahun,
            'semester' => $semester,
            'kembaliUrl' => $this->urlKembali(
                $kelasId ? '/admin/nilai/'.$kelasId : '/admin/nilai',
                $request
            ),
        ]);
    }

    /**
     * @return array{kelas?: string|null, mata_pelajaran?: string|null, tahun?: string|null, semester?: string|null, cari?: string|null}
     */
    private function validateNilaiFilters(Request $request): array
    {
        return $request->validate([
            'kelas' => ['nullable', 'string', 'max:255'],
            'mata_pelajaran' => ['nullable', 'string', 'max:255'],
            'tahun' => ['nullable', 'string', 'regex:/^(Semua|[0-9]{4})$/'],
            'semester' => ['nullable', 'in:Semua,Ganjil,Genap'],
            'cari' => ['nullable', 'string', 'max:255'],
        ]);
    }

    /**
     * @return Collection<int, Kelas>
     */
    private function ambilKelasDenganNilai(string $tahun, string $semester): Collection
    {
        $kelasNames = Jadwal::query()
            ->whereIn('id', $this->jadwalNilaiPadaPeriode($tahun, $semester))
            ->select('kelas');

        return Kelas::query()
            ->whereIn('nama_kelas', $kelasNames)
            ->orderBy('nama_kelas')
            ->get(['id', 'nama_kelas']);
    }

    /**
     * @return Collection<int, string>
     */
    private function mapelNilaiOptions(string $tahun, string $semester): Collection
    {
        return Jadwal::query()
            ->whereIn('id', $this->jadwalNilaiPadaPeriode($tahun, $semester))
            ->distinct()
            ->orderBy('mata_pelajaran')
            ->pluck('mata_pelajaran');
    }

    /**
     * @return Collection<int, string>
     */
    private function tahunNilaiOptions(): Collection
    {
        return Pertemuan::query()
            ->whereIn('jadwal_id', Nilai::query()->select('jadwal_id'))
            ->pluck('tanggal')
            ->map(fn ($tanggal): string => (string) Carbon::parse($tanggal)->year)
            ->unique()
            ->sortDesc()
            ->values();
    }

    private function jadwalNilaiPadaPeriode(string $tahun, string $semester): Builder
    {
        $jadwalIds = Nilai::query()->select('jadwal_id');

        if ($tahun === 'Semua' && $semester === 'Semua') {
            return $jadwalIds;
        }

        $pertemuanQuery = Pertemuan::query()
            ->select('jadwal_id')
            ->whereIn('jadwal_id', $jadwalIds);

        if ($tahun !== 'Semua') {
            $pertemuanQuery->whereYear('tanggal', (int) $tahun);
        }

        if ($semester === 'Ganjil') {
            $pertemuanQuery->whereMonth('tanggal', '>=', 7);
        } elseif ($semester === 'Genap') {
            $pertemuanQuery->whereMonth('tanggal', '<=', 6);
        }

        return $pertemuanQuery;
    }

    private function ambilNilaiSantri(?string $kelas, ?string $mapel, string $tahun = 'Semua', string $semester = 'Semua'): Collection
    {
        $nilaiQuery = function (HasMany $query) use ($mapel, $tahun, $semester): void {
            if ($mapel !== null) {
                $query->whereHas('jadwal', function (Builder $jadwalQuery) use ($mapel): void {
                    $jadwalQuery->where('mata_pelajaran', $mapel);
                });
            }

            if ($tahun !== 'Semua' || $semester !== 'Semua') {
                $query->whereIn('jadwal_id', $this->jadwalNilaiPadaPeriode($tahun, $semester));
            }
        };

        $query = Santri::query()->with([
            'nilais' => $nilaiQuery,
            'nilais.jadwal',
        ]);

        if ($kelas) {
            $query->where('kelas', $kelas);
        }

        return $query->orderBy('nama')->get();
    }

    // Method untuk Laporan Absensi Santri
    public function absensiSantri(Request $request)
    {
        $filters = $request->validate([
            'kelas' => ['nullable', 'string', 'max:255'],
            'mata_pelajaran' => ['nullable', 'string', 'max:255'],
            'hari' => ['nullable', 'string', 'max:32'],
            'semester' => ['nullable', 'in:Semua,Ganjil,Genap'],
        ]);

        $kelas = $filters['kelas'] ?? 'Semua';
        $mapel = $filters['mata_pelajaran'] ?? 'Semua';
        $hari = $filters['hari'] ?? 'Semua';
        $semester = $filters['semester'] ?? 'Semua';

        $pertemuanQuery = Pertemuan::query()->select('jadwal_id');
        $this->filterPertemuanPeriode($pertemuanQuery, null, $semester);

        $jadwals = Jadwal::query()
            ->whereIn('id', $pertemuanQuery)
            ->when($kelas !== 'Semua', fn ($query) => $query->where('kelas', $kelas))
            ->when($mapel !== 'Semua', fn ($query) => $query->where('mata_pelajaran', $mapel))
            ->when($hari !== 'Semua', fn ($query) => $query->where('hari', $hari))
            ->orderBy('kelas')
            ->orderBy('mata_pelajaran')
            ->orderBy('hari')
            ->orderBy('waktu_mulai')
            ->get();

        return view('admin.absensi_santri_index', [
            'jadwals' => $jadwals,
            'kelasOptions' => Jadwal::query()->whereNotNull('kelas')->distinct()->orderBy('kelas')->pluck('kelas'),
            'mapelOptions' => Jadwal::query()->whereNotNull('mata_pelajaran')->distinct()->orderBy('mata_pelajaran')->pluck('mata_pelajaran'),
            'hariOptions' => Jadwal::query()->whereNotNull('hari')->distinct()->orderBy('hari')->pluck('hari'),
            'selectedKelas' => $kelas,
            'selectedMapel' => $mapel,
            'selectedHari' => $hari,
            'selectedSemester' => $semester,
        ]);
    }

    public function absensiSantriDetail(Request $request, int $jadwal_id)
    {
        $jadwal = Jadwal::findOrFail($jadwal_id);
        $filters = $request->validate([
            'kelas' => ['nullable', 'string', 'max:255'],
            'mata_pelajaran' => ['nullable', 'string', 'max:255'],
            'tahun' => ['nullable', 'integer', 'between:2000,2100'],
            'semester' => ['nullable', 'in:Semua,Ganjil,Genap'],
        ]);

        $selectedKelas = $filters['kelas'] ?? $jadwal->kelas;
        $selectedMapel = $filters['mata_pelajaran'] ?? $jadwal->mata_pelajaran;
        $tahun = (int) ($filters['tahun'] ?? now()->year);
        $semester = $filters['semester'] ?? 'Semua';

        $santris = $this->ambilAbsensiSantri(
            $selectedKelas === 'Semua' ? null : $selectedKelas,
            $selectedMapel === 'Semua' ? null : $selectedMapel,
            $tahun,
            $semester
        );

        return view('admin.absensi_santri_detail', [
            'jadwal' => $jadwal,
            'santris' => $santris,
            'kelasOptions' => Jadwal::query()->whereNotNull('kelas')->distinct()->orderBy('kelas')->pluck('kelas'),
            'mapelOptions' => Jadwal::query()->whereNotNull('mata_pelajaran')->distinct()->orderBy('mata_pelajaran')->pluck('mata_pelajaran'),
            'selectedKelas' => $selectedKelas,
            'selectedMapel' => $selectedMapel,
            'tahun' => $tahun,
            'semester' => $semester,
        ]);
    }

    // Export Absensi Santri ke CSV (bisa dibuka di Excel)
    public function exportAbsensiSantri(Request $request)
    {
        $filters = $request->validate([
            'kelas' => ['nullable', 'string', 'max:255'],
            'mata_pelajaran' => ['nullable', 'string', 'max:255'],
            'tahun' => ['nullable', 'integer', 'between:2000,2100'],
            'semester' => ['nullable', 'in:Semua,Ganjil,Genap'],
        ]);

        $kelas = $filters['kelas'] ?? null;
        $mapel = $filters['mata_pelajaran'] ?? null;
        $tahun = isset($filters['tahun']) ? (int) $filters['tahun'] : null;
        $semester = $filters['semester'] ?? 'Semua';

        $santris = $this->ambilAbsensiSantri($kelas, $mapel, $tahun, $semester);

        $namaFile = 'absensi-santri-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($santris) {
            $out = fopen('php://output', 'w');

            // BOM supaya Excel membaca UTF-8 dengan benar
            fwrite($out, "\xEF\xBB\xBF");

            // Pemisah titik koma supaya langsung rapi di Excel versi Indonesia
            fputcsv($out, ['No', 'Nama Santri', 'Kelas', 'Hadir', 'Izin', 'Sakit', 'Alpha'], ';');

            foreach ($santris as $index => $s) {
                fputcsv($out, [
                    $index + 1,
                    $s->nama,
                    $s->kelas,
                    $s->absensiSantri->where('status', 'Hadir')->count(),
                    $s->absensiSantri->where('status', 'Izin')->count(),
                    $s->absensiSantri->where('status', 'Sakit')->count(),
                    $s->absensiSantri->whereIn('status', ['Alfa', 'Alpha'])->count(),
                ], ';');
            }

            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // Query bersama untuk tampilan dan export
    private function ambilAbsensiSantri($kelas, $mapel, ?int $tahun = null, string $semester = 'Semua')
    {
        $query = Santri::with(['absensiSantri' => function ($q) use ($mapel, $tahun, $semester) {
            $q->whereHas('pertemuan', function ($pertemuanQuery) use ($mapel, $tahun, $semester) {
                if ($mapel && $mapel !== 'Semua') {
                    $pertemuanQuery->whereHas('jadwal', function ($jadwalQuery) use ($mapel) {
                        $jadwalQuery->where('mata_pelajaran', $mapel);
                    });
                }

                $this->filterPertemuanPeriode($pertemuanQuery, $tahun, $semester);
            });
        }]);

        if ($kelas && $kelas !== 'Semua') {
            $query->where('kelas', $kelas);
        }

        return $query->orderBy('nama')->get();
    }

    private function filterPertemuanPeriode($query, ?int $tahun, string $semester)
    {
        if ($tahun !== null) {
            $query->whereYear('tanggal', $tahun);
        }

        if ($semester === 'Ganjil') {
            $query->whereMonth('tanggal', '>=', 7);
        } elseif ($semester === 'Genap') {
            $query->whereMonth('tanggal', '<=', 6);
        }

        return $query;
    }

    /**
     * URL kembali ke halaman laporan dengan filter yang masih aktif.
     */
    private function urlKembali(string $path, Request $request): string
    {
        $query = array_filter([
            'kelas' => $request->query('kelas'),
            'mata_pelajaran' => $request->query('mata_pelajaran'),
            'tahun' => $request->query('tahun'),
            'semester' => $request->query('semester'),
        ], fn ($value) => $value !== null && $value !== '');

        return $query ? url($path).'?'.http_build_query($query) : url($path);
    }
}
