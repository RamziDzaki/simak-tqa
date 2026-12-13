<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Santri;
use App\Models\AbsensiSantri;

class LaporanController extends Controller
{
    // Method untuk Laporan Nilai
    public function nilai(Request $request)
    {
        $kelas = $request->query('kelas');
        $mapel = $request->query('mata_pelajaran');

        $santris = $this->ambilNilaiSantri($kelas, $mapel);

        return view('admin.nilai', compact('santris', 'kelas', 'mapel'));
    }

    // Export Nilai Santri ke CSV (bisa dibuka di Excel)
    public function exportNilai(Request $request)
    {
        $kelas = $request->query('kelas');
        $mapel = $request->query('mata_pelajaran');

        $santris = $this->ambilNilaiSantri($kelas, $mapel);

        // Kumpulkan semua nama mata pelajaran untuk dijadikan kolom
        $daftarMapel = $santris
            ->flatMap(fn ($s) => $s->nilais->map(fn ($n) => $n->jadwal->mata_pelajaran ?? '-'))
            ->unique()
            ->sort()
            ->values();

        $namaFile = 'nilai-santri-' . now()->format('Ymd-His') . '.csv';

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
    public function cetakNilai(Request $request)
    {
        $kelas = $request->query('kelas');
        $mapel = $request->query('mata_pelajaran');

        $santris = $this->ambilNilaiSantri($kelas, $mapel)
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

        return view('admin.cetak_nilai', [
            'rekap' => $rekap,
            'daftarMapel' => $daftarMapel,
            'kelas' => $kelas,
            'mapel' => $mapel,
            'kembaliUrl' => $this->urlKembali('/admin/nilai', $request),
        ]);
    }

    // Query bersama untuk tampilan dan export nilai
    private function ambilNilaiSantri($kelas, $mapel)
    {
        $query = Santri::with([
            'nilais' => function($q) use ($mapel) {
                if ($mapel) {
                    $q->whereHas('jadwal', function($q2) use ($mapel) {
                        $q2->where('mata_pelajaran', $mapel);
                    });
                }
            },
            'nilais.jadwal',
        ]);

        if ($kelas) {
            $query->where('kelas', $kelas);
        }

        return $query->get();
    }

    // Method untuk Laporan Absensi Santri
    public function absensiSantri(Request $request)
    {
        $kelas = $request->query('kelas');
        $mapel = $request->query('mata_pelajaran');

        $santris = $this->ambilAbsensiSantri($kelas, $mapel);

        return view('admin.absensi_santri', compact('santris', 'kelas', 'mapel'));
    }

    // Export Absensi Santri ke CSV (bisa dibuka di Excel)
    public function exportAbsensiSantri(Request $request)
    {
        $kelas = $request->query('kelas');
        $mapel = $request->query('mata_pelajaran');

        $santris = $this->ambilAbsensiSantri($kelas, $mapel);

        $namaFile = 'absensi-santri-' . now()->format('Ymd-His') . '.csv';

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
                    $s->absensiSantri->where('status', 'Alfa')->count(),
                ], ';');
            }

            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // Query bersama untuk tampilan dan export
    private function ambilAbsensiSantri($kelas, $mapel)
    {
        $query = Santri::with(['absensiSantri' => function($q) use ($mapel) {
            if ($mapel) {
                $q->whereHas('pertemuan.jadwal', function($q2) use ($mapel) {
                    $q2->where('mata_pelajaran', $mapel);
                });
            }
        }]);

        if ($kelas) {
            $query->where('kelas', $kelas);
        }

        return $query->get();
    }

    /**
     * URL kembali ke halaman laporan dengan filter yang masih aktif.
     */
    private function urlKembali(string $path, Request $request): string
    {
        $query = array_filter([
            'kelas' => $request->query('kelas'),
            'mata_pelajaran' => $request->query('mata_pelajaran'),
        ], fn ($value) => $value !== null && $value !== '');

        return $query ? url($path).'?'.http_build_query($query) : url($path);
    }
}
