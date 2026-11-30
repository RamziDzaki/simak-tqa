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

        $query = Santri::with(['nilais' => function($q) use ($mapel) {
            if ($mapel) {
                $q->whereHas('jadwal', function($q2) use ($mapel) {
                    $q2->where('mata_pelajaran', $mapel);
                });
            }
        }]);

        if ($kelas) {
            $query->where('kelas', $kelas);
        }

        $santris = $query->get();

        return view('admin.nilai', compact('santris', 'kelas', 'mapel'));
    }

    // Method untuk Laporan Absensi Santri
    public function absensiSantri(Request $request)
    {
        $kelas = $request->query('kelas');
        $mapel = $request->query('mata_pelajaran');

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

        $santris = $query->get();

        return view('admin.absensi_santri', compact('santris', 'kelas', 'mapel'));
    }
}