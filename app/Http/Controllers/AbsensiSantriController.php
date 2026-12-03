<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Santri;
use App\Models\AbsensiSantri;
use App\Models\Pertemuan;
use Carbon\Carbon;

class AbsensiSantriController extends Controller
{
    public function scan($qr_code)
    {
        $pertemuan = Pertemuan::where('qr_token', $qr_code)
            ->with('jadwal')
            ->first();

        if (!$pertemuan) {
            return view('absensi.hasil', [
                'status' => 'error',
                'message' => 'QR Code pertemuan tidak dikenali.'
            ]);
        }

        if (Carbon::parse($pertemuan->tanggal)->toDateString() !== Carbon::today()->toDateString()) {
            return view('absensi.hasil', [
                'status' => 'error',
                'message' => 'Absensi hanya dapat dilakukan pada tanggal pertemuan.'
            ]);
        }

        $santris = Santri::where('kelas', $pertemuan->jadwal->kelas)
            ->where('status', 'Aktif')
            ->orderBy('nama')
            ->get();

        return view('absensi.pilih_santri', compact(
            'pertemuan',
            'santris',
            'qr_code'
        ));
    }

    public function simpan(Request $request, $qr_code)
    {
        $request->validate([
            'santri_id' => 'required|integer|exists:santris,id',
        ]);

        $pertemuan = Pertemuan::where('qr_token', $qr_code)
            ->with('jadwal')
            ->first();

        if (!$pertemuan) {
            return view('absensi.hasil', [
                'status' => 'error',
                'message' => 'QR Code pertemuan tidak dikenali.'
            ]);
        }

        if (Carbon::parse($pertemuan->tanggal)->toDateString() !== Carbon::today()->toDateString()) {
            return view('absensi.hasil', [
                'status' => 'error',
                'message' => 'Absensi hanya dapat dilakukan pada tanggal pertemuan.'
            ]);
        }

        $santri = Santri::where('id', $request->santri_id)
            ->where('kelas', $pertemuan->jadwal->kelas)
            ->where('status', 'Aktif')
            ->first();

        if (!$santri) {
            return view('absensi.hasil', [
                'status' => 'error',
                'message' => 'Data santri tidak valid untuk pertemuan ini.'
            ]);
        }

        // firstOrCreate aman terhadap double-scan: unique index
        // (pertemuan_id, santri_id) mencegah baris ganda, dan Laravel
        // mengembalikan baris yang sudah ada tanpa melempar error.
        $absensi = AbsensiSantri::firstOrCreate(
            ['pertemuan_id' => $pertemuan->id, 'santri_id' => $santri->id],
            ['status' => 'Hadir', 'keterangan' => 'Scan QR']
        );

        if (! $absensi->wasRecentlyCreated) {
            return view('absensi.hasil', [
                'status' => 'info',
                'message' => 'Anda sudah melakukan absensi pada pertemuan ini.'
            ]);
        }

        return view('absensi.hasil', [
            'status' => 'success',
            'message' => 'Absensi berhasil! Anda tercatat hadir.'
        ]);
    }
}
