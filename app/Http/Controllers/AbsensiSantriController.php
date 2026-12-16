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

        if ($pertemuan->qr_token_expires_at && $pertemuan->qr_token_expires_at->isPast()) {
            return view('absensi.hasil', [
                'status' => 'error',
                'message' => 'QR Code sudah kedaluwarsa. Minta Guru generate ulang.'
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

        if ($pertemuan->qr_token_expires_at && $pertemuan->qr_token_expires_at->isPast()) {
            return view('absensi.hasil', [
                'status' => 'error',
                'message' => 'QR Code sudah kedaluwarsa. Minta Guru generate ulang.'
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

    public function scanSantri($qr_code)
    {
        $santri = Santri::where('qr_code', $qr_code)->first();

        if (!$santri) {
            return view('absensi.hasil', [
                'status' => 'error',
                'message' => 'QR Code santri tidak dikenali.'
            ]);
        }

        $pertemuans = Pertemuan::whereHas('jadwal', fn ($q) => $q->where('kelas', $santri->kelas))
            ->whereDate('tanggal', Carbon::today())
            ->with('jadwal')
            ->get();

        if ($pertemuans->isEmpty()) {
            return view('absensi.hasil', [
                'status' => 'error',
                'message' => 'Tidak ada pertemuan hari ini untuk kelas Anda.'
            ]);
        }

        return view('absensi.pilih_pertemuan_santri', compact(
            'santri',
            'pertemuans',
            'qr_code'
        ));
    }

    public function simpanSantri(Request $request, $qr_code)
    {
        $request->validate([
            'pertemuan_id' => 'required|exists:pertemuans,id',
        ]);

        $santri = Santri::where('qr_code', $qr_code)->first();

        if (!$santri) {
            return view('absensi.hasil', [
                'status' => 'error',
                'message' => 'QR Code santri tidak dikenali.'
            ]);
        }

        $pertemuan = Pertemuan::with('jadwal')->find($request->pertemuan_id);

        if (!$pertemuan) {
            return view('absensi.hasil', [
                'status' => 'error',
                'message' => 'Pertemuan tidak dikenali.'
            ]);
        }

        if (Carbon::parse($pertemuan->tanggal)->toDateString() !== Carbon::today()->toDateString()) {
            return view('absensi.hasil', [
                'status' => 'error',
                'message' => 'Absensi hanya dapat dilakukan pada tanggal pertemuan.'
            ]);
        }

        if ($santri->kelas !== $pertemuan->jadwal->kelas) {
            return view('absensi.hasil', [
                'status' => 'error',
                'message' => 'Data santri tidak valid untuk pertemuan ini.'
            ]);
        }

        $absensi = AbsensiSantri::firstOrCreate(
            ['pertemuan_id' => $pertemuan->id, 'santri_id' => $santri->id],
            ['status' => 'Hadir', 'keterangan' => 'Scan QR Santri']
        );

        if (! $absensi->wasRecentlyCreated) {
            return view('absensi.hasil', [
                'status' => 'info',
                'message' => 'Anda sudah absen di pertemuan ini.'
            ]);
        }

        return view('absensi.hasil', [
            'status' => 'success',
            'message' => 'Absensi berhasil dicatat.'
        ]);
    }
}
