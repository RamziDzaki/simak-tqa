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
}