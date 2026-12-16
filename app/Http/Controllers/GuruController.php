<?php

namespace App\Http\Controllers;

use App\Models\AbsensiGuru;
use App\Models\AbsensiSantri;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Pertemuan;
use App\Models\Santri;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class GuruController extends Controller
{
    public function dashboard()
    {
        $guru = Auth::user();

        $hariIni = Carbon::now()->locale('id')->isoFormat('dddd');
        $jadwalHariIni = Jadwal::where('guru', $guru->name)->where('hari', $hariIni)->get();
        $ruanganByKelas = Kelas::query()
            ->whereIn('nama_kelas', $jadwalHariIni->pluck('kelas'))
            ->pluck('ruangan', 'nama_kelas');

        foreach ($jadwalHariIni as $j) {
            $j->ruangan = $ruanganByKelas->get($j->kelas);
            $waktuMulai = Carbon::parse($j->waktu_mulai);
            $waktuSelesai = Carbon::parse($j->waktu_selesai);
            $sekarang = Carbon::now();

            if ($sekarang->between($waktuMulai, $waktuSelesai)) {
                $j->status = 'Berlangsung';
                $j->warna = 'bg-success-subtle text-success';
            } elseif ($sekarang->lt($waktuMulai)) {
                $j->status = 'Belum';
                $j->warna = 'bg-danger-subtle text-danger';
            } else {
                $j->status = 'Selesai';
                $j->warna = 'bg-secondary-subtle text-secondary';
            }
        }

        $totalMapel = Jadwal::where('guru', $guru->name)->distinct('mata_pelajaran')->count('mata_pelajaran');
        $jadwalSelesai = $jadwalHariIni->filter(fn ($j) => $j->status === 'Selesai')->count();

        return view('guru.dashboard', compact('guru', 'jadwalHariIni', 'totalMapel', 'jadwalSelesai', 'hariIni'));
    }

    public function jadwalIndex()
    {
        $guru = Auth::user();
        $jadwals = Jadwal::where('guru', $guru->name)->get();

        $ruanganByKelas = Kelas::query()
            ->whereIn('nama_kelas', $jadwals->pluck('kelas'))
            ->pluck('ruangan', 'nama_kelas');
        $pertemuansByJadwal = Pertemuan::query()
            ->whereIn('jadwal_id', $jadwals->pluck('id'))
            ->orderBy('tanggal')
            ->get()
            ->groupBy('jadwal_id');
        $sekarang = Carbon::now();

        foreach ($jadwals as $jadwal) {
            $jadwal->ruangan = $ruanganByKelas->get($jadwal->kelas);
            $riwayatPertemuan = $pertemuansByJadwal->get($jadwal->id, collect());

            // Prioritaskan jadwal yang memang berlangsung hari ini, walau belum
            // punya baris pertemuan bertanggal hari ini. Tanpa ini, kartu jatuh
            // ke pertemuan terakhir (masa lalu) dan tampil "Selesai" padahal
            // jam mengajarnya sedang berlangsung.
            $pertemuanHariIni = $riwayatPertemuan->first(
                fn (Pertemuan $item): bool => Carbon::parse($item->tanggal)->isSameDay($sekarang)
            );
            $hariIni = mb_strtolower($sekarang->locale('id')->isoFormat('dddd'));
            $hariJadwal = mb_strtolower(trim($jadwal->hari));

            if ($pertemuanHariIni) {
                $tanggalJadwal = Carbon::parse($pertemuanHariIni->tanggal)->startOfDay();
            } elseif ($hariJadwal === $hariIni) {
                $tanggalJadwal = $sekarang->copy()->startOfDay();
            } else {
                $pertemuanBerikutnya = $riwayatPertemuan->first(
                    fn (Pertemuan $item): bool => Carbon::parse($item->tanggal)
                        ->startOfDay()
                        ->gt($sekarang->copy()->startOfDay())
                );

                $tanggalJadwal = $pertemuanBerikutnya
                    ? Carbon::parse($pertemuanBerikutnya->tanggal)->startOfDay()
                    : $this->tanggalBerikutnyaUntukHari($jadwal->hari, $sekarang);
            }

            $jadwal->tanggal_jadwal = $tanggalJadwal;
            [$jadwal->status, $jadwal->warna] = $this->statusPertemuan(
                $tanggalJadwal->toDateString(),
                $jadwal->waktu_mulai,
                $jadwal->waktu_selesai,
                $sekarang
            );
        }

        return view('guru.jadwal', compact('guru', 'jadwals'));
    }

    private function tanggalBerikutnyaUntukHari(string $hari, Carbon $sekarang): Carbon
    {
        $hariDalamMinggu = [
            'minggu' => Carbon::SUNDAY,
            'senin' => Carbon::MONDAY,
            'selasa' => Carbon::TUESDAY,
            'rabu' => Carbon::WEDNESDAY,
            'kamis' => Carbon::THURSDAY,
            'jumat' => Carbon::FRIDAY,
            'sabtu' => Carbon::SATURDAY,
        ];
        $hariTujuan = $hariDalamMinggu[mb_strtolower(trim($hari))] ?? $sekarang->dayOfWeek;
        $selisihHari = ($hariTujuan - $sekarang->dayOfWeek + 7) % 7;

        return $sekarang->copy()->startOfDay()->addDays($selisihHari);
    }

    public function pertemuanIndex($id)
    {
        $guru = Auth::user();
        $jadwal = Jadwal::findOrFail($id);

        if ($jadwal->guru !== $guru->name) {
            return redirect('/guru/jadwal')->with('error', 'Anda tidak berhak mengakses jadwal ini.');
        }

        $pertemuans = Pertemuan::where('jadwal_id', $id)->orderBy('pertemuan_ke', 'asc')->get();

        $kelas = Kelas::where('nama_kelas', $jadwal->kelas)->first();
        $ruangan = $kelas?->ruangan;
        $jumlahSantri = Santri::where('kelas', $jadwal->kelas)->count();

        $sekarang = Carbon::now();

        foreach ($pertemuans as $pertemuan) {
            [$pertemuan->status, $pertemuan->warna] = $this->statusPertemuan(
                $pertemuan->tanggal,
                $jadwal->waktu_mulai,
                $jadwal->waktu_selesai,
                $sekarang
            );
        }

        $pertemuanHariIni = $pertemuans->first(
            fn (Pertemuan $pertemuan) => Carbon::parse($pertemuan->tanggal)->isToday()
        );

        // Jadwal yang memang jatuh pada hari ini boleh memulai pertemuan baru
        // walau admin belum men-generate baris pertemuan untuk tanggal ini.
        $hariIni = mb_strtolower($sekarang->locale('id')->isoFormat('dddd'));
        $bisaMulaiHariIni = ! $pertemuanHariIni
            && mb_strtolower(trim($jadwal->hari)) === $hariIni;

        if ($pertemuanHariIni) {
            $statusHariIni = $pertemuanHariIni->status;
            $warnaHariIni = $pertemuanHariIni->warna;
        } elseif ($bisaMulaiHariIni) {
            [$statusHariIni, $warnaHariIni] = $this->statusPertemuan(
                $sekarang->toDateString(),
                $jadwal->waktu_mulai,
                $jadwal->waktu_selesai,
                $sekarang
            );
        } else {
            $statusHariIni = 'Tidak Ada Pertemuan Hari Ini';
            $warnaHariIni = 'bg-secondary-subtle text-secondary';
        }

        return view('guru.pertemuan', compact(
            'guru',
            'jadwal',
            'pertemuans',
            'ruangan',
            'jumlahSantri',
            'pertemuanHariIni',
            'bisaMulaiHariIni',
            'statusHariIni',
            'warnaHariIni'
        ));
    }

    /**
     * Buat (atau pakai ulang) pertemuan bertanggal hari ini untuk jadwal yang
     * sedang berjalan, lalu arahkan guru ke pilihan metode absensi.
     */
    public function mulaiPertemuanHariIni($id)
    {
        $jadwal = $this->jadwalMilikGuru($id);
        $sekarang = Carbon::now();
        $hariIni = mb_strtolower($sekarang->locale('id')->isoFormat('dddd'));

        if (mb_strtolower(trim($jadwal->hari)) !== $hariIni) {
            return redirect('/guru/jadwal/'.$jadwal->id.'/pertemuan')
                ->with('error', 'Pertemuan hanya bisa dimulai pada hari jadwal.');
        }

        $pertemuan = Pertemuan::firstOrCreate(
            [
                'jadwal_id' => $jadwal->id,
                'tanggal' => $sekarang->toDateString(),
            ],
            [
                'pertemuan_ke' => (int) Pertemuan::where('jadwal_id', $jadwal->id)
                    ->max('pertemuan_ke') + 1,
            ]
        );

        return redirect('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id)
            ->with('success', 'Pertemuan hari ini siap. Silakan pilih metode absensi.');
    }

    /**
     * Status pertemuan dihitung dari tanggal pertemuan dan jam jadwal.
     *
     * @return array{0: string, 1: string} [label, kelas warna badge]
     */
    private function statusPertemuan(string $tanggal, string $mulai, string $selesai, Carbon $sekarang): array
    {
        $awal = Carbon::parse($tanggal.' '.$mulai);
        $akhir = Carbon::parse($tanggal.' '.$selesai);

        if ($sekarang->between($awal, $akhir)) {
            return ['Sedang Berlangsung', 'bg-success-subtle text-success'];
        }

        if ($sekarang->lt($awal)) {
            return ['Belum Dimulai', 'bg-secondary-subtle text-secondary'];
        }

        return ['Selesai', 'bg-danger-subtle text-danger'];
    }

    public function editSubbab($id, $pertemuan_id)
    {
        $jadwal = $this->jadwalMilikGuru($id);
        $pertemuan = $this->pertemuanMilikJadwal($jadwal, $pertemuan_id);

        return view('guru.subbab_edit', compact('jadwal', 'pertemuan'));
    }

    public function updateSubbab(Request $request, $id, $pertemuan_id)
    {
        $jadwal = $this->jadwalMilikGuru($id);
        $pertemuan = $this->pertemuanMilikJadwal($jadwal, $pertemuan_id);

        $request->merge([
            'sub_materi' => trim((string) $request->input('sub_materi')),
        ]);

        $validated = $request->validate([
            'sub_materi' => [
                'required',
                'string',
                'max:65535',
                function ($attribute, $value, $fail) {
                    if (strlen($value) > 65535) {
                        $fail('Sub materi maksimal 65.535 byte.');
                    }
                },
            ],
        ], [
            'sub_materi.required' => 'Sub materi wajib diisi.',
            'sub_materi.string' => 'Sub materi harus berupa teks.',
            'sub_materi.max' => 'Sub materi maksimal 65.535 karakter.',
        ]);

        $pertemuan->update(['sub_materi' => $validated['sub_materi']]);

        return redirect('/guru/jadwal/'.$jadwal->id.'/pertemuan')
            ->with('success', 'Sub materi berhasil disimpan!');
    }

    public function pilihMetodeAbsensi($id, $pertemuan_id)
    {
        $guru = Auth::user();
        $jadwal = $this->jadwalMilikGuru($id);
        $pertemuan = $this->pertemuanMilikJadwal($jadwal, $pertemuan_id);

        return view('guru.pilih_absensi', compact('guru', 'jadwal', 'pertemuan'));
    }

    public function scanAbsensi($id, $pertemuan_id)
    {
        $guru = Auth::user();
        $jadwal = Jadwal::findOrFail($id);
        $pertemuan = Pertemuan::findOrFail($pertemuan_id);

        // Pastikan guru hanya mengakses jadwal miliknya
        if ($jadwal->guru !== $guru->name || $pertemuan->jadwal_id != $jadwal->id) {
            return redirect('/guru/jadwal')
                ->with('error', 'Anda tidak berhak mengakses jadwal ini.');
        }

        // Pastikan absensi hanya dilakukan pada tanggal pertemuan (WIB).
        $tanggalPertemuan = Carbon::parse($pertemuan->tanggal)->toDateString();
        $hariIni = Carbon::now('Asia/Jakarta')->toDateString();

        if ($tanggalPertemuan !== $hariIni) {
            return redirect('/guru/jadwal/'.$id.'/pertemuan')
                ->with('error', 'Absensi hanya bisa dilakukan pada tanggal pertemuan.');
        }

        // Ambil santri aktif dan data absensi.
        $santris = Santri::where('kelas', $jadwal->kelas)
            ->where('status', 'Aktif')
            ->orderBy('nama')
            ->get();

        $absensi = AbsensiSantri::where('pertemuan_id', $pertemuan_id)
            ->with('santri')
            ->get();

        // QR pertemuan dipakai santri untuk absensi mandiri lewat kamera HP
        // tanpa akun. Token dibuat sekali dan berlaku sampai akhir hari.
        if (blank($pertemuan->qr_token)) {
            $pertemuan->qr_token = Str::random(40);
        }

        $pertemuan->qr_token_expires_at = Carbon::parse($pertemuan->tanggal)->endOfDay();
        $pertemuan->save();

        $qrSesi = QrCode::format('svg')
            ->size(320)
            ->margin(4)
            ->errorCorrection('M')
            ->generate(route('absensi.scan', $pertemuan->qr_token));

        return view('guru.scan_absensi', compact(
            'guru',
            'jadwal',
            'pertemuan',
            'santris',
            'absensi',
            'qrSesi'
        ));
    }

    /**
     * Simpan absensi dari hasil scan QR santri oleh guru pemilik jadwal.
     */
    public function simpanScanSantri(Request $request, $id, $pertemuan_id)
    {
        $jadwal = $this->jadwalMilikGuru($id);
        $pertemuan = $this->pertemuanMilikJadwal($jadwal, $pertemuan_id);

        $validated = $request->validate([
            'qr' => ['required', 'string', 'max:2048'],
        ], [
            'qr.required' => 'Isi QR tidak terbaca. Coba scan ulang.',
            'qr.string' => 'Isi QR tidak valid.',
            'qr.max' => 'Isi QR terlalu panjang.',
        ]);

        if (Carbon::parse($pertemuan->tanggal)->toDateString() !== Carbon::now('Asia/Jakarta')->toDateString()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Absensi hanya bisa dilakukan pada tanggal pertemuan.',
            ], 422);
        }

        $kode = $this->kodeSantriDariQr($validated['qr']);

        if ($kode === '') {
            return response()->json([
                'status' => 'error',
                'message' => 'QR Code santri tidak dikenali.',
            ], 422);
        }

        $santri = Santri::where('qr_code', $kode)->first();

        if (! $santri) {
            return response()->json([
                'status' => 'error',
                'message' => 'QR Code santri tidak dikenali.',
            ], 404);
        }

        if ($santri->kelas !== $jadwal->kelas) {
            return response()->json([
                'status' => 'error',
                'message' => 'Santri ini bukan anggota kelas '.$jadwal->kelas.'.',
            ], 422);
        }

        if ($santri->status !== 'Aktif') {
            return response()->json([
                'status' => 'error',
                'message' => 'Santri '.$santri->nama.' tidak aktif.',
            ], 422);
        }

        try {
            $absensi = AbsensiSantri::firstOrCreate(
                ['pertemuan_id' => $pertemuan->id, 'santri_id' => $santri->id],
                ['status' => 'Hadir', 'keterangan' => 'Scan QR Santri']
            );
        } catch (QueryException $e) {
            // Konflik dengan proses lain (mis. scan bersamaan).
            if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
                throw $e;
            }

            $absensi = AbsensiSantri::where('pertemuan_id', $pertemuan->id)
                ->where('santri_id', $santri->id)
                ->first();

            if (! $absensi) {
                throw $e;
            }
        }

        $hadir = AbsensiSantri::where('pertemuan_id', $pertemuan->id)
            ->where('status', 'Hadir')
            ->count();

        $total = Santri::where('kelas', $jadwal->kelas)
            ->where('status', 'Aktif')
            ->count();

        $dataSantri = [
            'id' => $santri->id,
            'nama' => $santri->nama,
            'kelas' => $santri->kelas,
        ];

        if (! $absensi->wasRecentlyCreated) {
            return response()->json([
                'status' => 'info',
                'message' => $santri->nama.' sudah tercatat '.$absensi->status.' pada pertemuan ini.',
                'santri' => $dataSantri,
                'absensi' => [
                    'status' => $absensi->status,
                    'keterangan' => $absensi->keterangan,
                ],
                'hadir' => $hadir,
                'total' => $total,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => $santri->nama.' tercatat Hadir.',
            'santri' => $dataSantri,
            'absensi' => [
                'status' => $absensi->status,
                'keterangan' => $absensi->keterangan,
            ],
            'hadir' => $hadir,
            'total' => $total,
        ], 201);
    }

    /**
     * Simpan absensi pertemuan: santri aktif yang belum punya data ditandai Alfa.
     * Data absensi yang sudah ada tidak ditimpa.
     */
    public function simpanAbsensiPertemuan($id, $pertemuan_id)
    {
        $jadwal = $this->jadwalMilikGuru($id);
        $pertemuan = $this->pertemuanMilikJadwal($jadwal, $pertemuan_id);

        if (Carbon::parse($pertemuan->tanggal)->toDateString() !== Carbon::now('Asia/Jakarta')->toDateString()) {
            return redirect('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/scan')
                ->with('error', 'Absensi hanya bisa disimpan pada tanggal pertemuan.');
        }

        $santriIds = Santri::where('kelas', $jadwal->kelas)
            ->where('status', 'Aktif')
            ->pluck('id');

        $sudahAbsen = AbsensiSantri::where('pertemuan_id', $pertemuan->id)
            ->pluck('santri_id')
            ->map(fn ($santriId) => (int) $santriId)
            ->all();

        $belumAbsen = $santriIds->reject(
            fn ($santriId) => in_array((int) $santriId, $sudahAbsen, true)
        );

        $jumlahDitandai = 0;

        DB::transaction(function () use ($pertemuan, $belumAbsen, &$jumlahDitandai) {
            foreach ($belumAbsen as $santriId) {
                $absensi = AbsensiSantri::firstOrCreate(
                    ['pertemuan_id' => $pertemuan->id, 'santri_id' => $santriId],
                    ['status' => 'Alfa', 'keterangan' => 'Finalisasi Absensi']
                );

                if ($absensi->wasRecentlyCreated) {
                    $jumlahDitandai++;
                }
            }
        });

        $pesan = $jumlahDitandai > 0
            ? $jumlahDitandai.' santri yang belum absen ditandai Alfa.'
            : 'Semua santri sudah memiliki data absensi.';

        return redirect('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/scan')
            ->with('success', $pesan);
    }

    /**
     * Halaman cetak rekap absensi satu pertemuan (bisa disimpan sebagai PDF).
     * Hanya untuk guru pemilik jadwal.
     */
    public function exportAbsensiPertemuan($id, $pertemuan_id)
    {
        $guru = Auth::user();
        $jadwal = $this->jadwalMilikGuru($id);
        $pertemuan = $this->pertemuanMilikJadwal($jadwal, $pertemuan_id);

        $santris = Santri::where('kelas', $jadwal->kelas)
            ->orderBy('nama')
            ->get();

        $absensi = AbsensiSantri::where('pertemuan_id', $pertemuan->id)
            ->get()
            ->keyBy('santri_id');

        $rekap = $santris->map(function ($santri) use ($absensi) {
            return [
                'nama' => $santri->nama,
                'status_santri' => $santri->status,
                'status' => $absensi->get($santri->id)->status ?? 'Belum Absen',
            ];
        });

        $ringkasan = [
            'Hadir' => $rekap->where('status', 'Hadir')->count(),
            'Izin' => $rekap->where('status', 'Izin')->count(),
            'Sakit' => $rekap->where('status', 'Sakit')->count(),
            'Alfa' => $rekap->where('status', 'Alfa')->count(),
            'Belum Absen' => $rekap->where('status', 'Belum Absen')->count(),
        ];

        return view('guru.cetak_absensi', [
            'guru' => $guru,
            'jadwal' => $jadwal,
            'pertemuan' => $pertemuan,
            'rekap' => $rekap,
            'ringkasan' => $ringkasan,
            'kembaliUrl' => url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual'),
        ]);
    }

    /**
     * Ambil kode santri dari isi QR. QR lama berisi URL, QR baru boleh berisi
     * kode mentah. Host tidak dipakai agar QR lama tetap terbaca.
     */
    private function kodeSantriDariQr(string $isi): string
    {
        $isi = trim($isi);

        if (preg_match('~/absensi/scan/santri/([^/?#]+)~i', $isi, $cocok)) {
            return trim(urldecode($cocok[1]));
        }

        return $isi;
    }

    public function absensiManual($id, $pertemuan_id)
    {
        $guru = Auth::user();
        $jadwal = $this->jadwalMilikGuru($id);
        $pertemuan = $this->pertemuanMilikJadwal($jadwal, $pertemuan_id);

        // Validasi: Absensi hanya bisa dilakukan pada tanggal pertemuan
        $tanggalPertemuan = Carbon::parse($pertemuan->tanggal)->toDateString();
        $hariIni = Carbon::now()->toDateString();

        if ($tanggalPertemuan !== $hariIni) {
            return redirect('/guru/jadwal/'.$jadwal->id.'/pertemuan')->with('error', 'Absensi hanya bisa dilakukan pada tanggal pertemuan ('.$pertemuan->tanggal.').');
        }

        $santris = Santri::where('kelas', $jadwal->kelas)->get();
        $absensi = AbsensiSantri::where('pertemuan_id', $pertemuan->id)->get()->keyBy('santri_id');

        return view('guru.absensi_manual', compact('guru', 'jadwal', 'pertemuan', 'santris', 'absensi'));
    }

    public function simpanAbsensiManual(Request $request, $id, $pertemuan_id)
    {
        $jadwal = $this->jadwalMilikGuru($id);
        $pertemuan = $this->pertemuanMilikJadwal($jadwal, $pertemuan_id);

        $validated = $request->validate([
            'status' => 'required|array',
            'status.*' => 'in:Hadir,Izin,Sakit,Alfa',
        ]);

        // Tolak santri yang bukan anggota kelas jadwal ini.
        $this->pastikanSantriKelas($jadwal, array_keys($validated['status']));

        try {
            DB::transaction(function () use ($pertemuan, $validated) {
                AbsensiSantri::where('pertemuan_id', $pertemuan->id)->delete();

                foreach ($validated['status'] as $santri_id => $status) {
                    AbsensiSantri::create([
                        'pertemuan_id' => $pertemuan->id,
                        'santri_id' => $santri_id,
                        'status' => $status,
                        'keterangan' => 'Input Manual',
                    ]);
                }
            });
        } catch (QueryException $e) {
            // Konflik dengan proses lain (mis. QR menyisip bersamaan).
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                return redirect('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual')
                    ->with('error', 'Terjadi konflik absensi. Silakan muat ulang halaman dan coba lagi.');
            }

            throw $e;
        }

        return redirect('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual')
            ->with('success', 'Absensi berhasil disimpan!');
    }

    /**
     * Cetak rekap kehadiran santri untuk satu pertemuan.
     * Hanya jadwal milik guru yang sedang login.
     */
    public function cetakAbsensiPertemuan($id, $pertemuan_id)
    {
        $guru = Auth::user();
        $jadwal = $this->jadwalMilikGuru($id);
        $pertemuan = $this->pertemuanMilikJadwal($jadwal, $pertemuan_id);

        $santris = Santri::where('kelas', $jadwal->kelas)
            ->orderBy('nama')
            ->get();

        $absensi = AbsensiSantri::where('pertemuan_id', $pertemuan->id)
            ->get()
            ->keyBy('santri_id');

        $rekap = $santris->map(function ($santri) use ($absensi) {
            return [
                'nama' => $santri->nama,
                'status_santri' => $santri->status,
                'status' => $absensi->get($santri->id)->status ?? 'Belum Absen',
            ];
        });

        $ringkasan = [
            'Hadir' => $rekap->where('status', 'Hadir')->count(),
            'Izin' => $rekap->where('status', 'Izin')->count(),
            'Sakit' => $rekap->where('status', 'Sakit')->count(),
            'Alfa' => $rekap->where('status', 'Alfa')->count(),
            'Belum Absen' => $rekap->where('status', 'Belum Absen')->count(),
        ];

        return view('guru.cetak_absensi', [
            'guru' => $guru,
            'jadwal' => $jadwal,
            'pertemuan' => $pertemuan,
            'rekap' => $rekap,
            'ringkasan' => $ringkasan,
            'kembaliUrl' => url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual'),
        ]);
    }

    public function absensiIndex()
    {
        $guru = Auth::user();
        $jadwals = Jadwal::where('guru', $guru->name)->get();
        $sekarang = Carbon::now();

        foreach ($jadwals as $j) {
            $absensi = AbsensiGuru::where('user_id', $guru->id)
                ->where('jadwal_id', $j->id)
                ->where('tanggal', $sekarang->toDateString())
                ->first();
            $j->sudah_absen = $absensi ? true : false;

            [$j->status, $j->warna] = $this->statusJadwalHariIni($j, $sekarang);

            // Tampilkan tanggal jadwal yang benar: hari ini untuk jadwal hari
            // ini, atau tanggal berikutnya untuk jadwal di hari lain.
            $hariIni = mb_strtolower($sekarang->locale('id')->isoFormat('dddd'));
            $jadwalHariIni = mb_strtolower(trim($j->hari)) === $hariIni;

            $j->tanggal_jadwal = $jadwalHariIni
                ? $sekarang->copy()->startOfDay()
                : $this->tanggalBerikutnyaUntukHari($j->hari, $sekarang);
        }

        return view('guru.absensi_index', compact('guru', 'jadwals'));
    }

    public function absenGuru($id)
    {
        $guru = Auth::user();
        $jadwal = $this->jadwalMilikGuru($id);

        $cek = AbsensiGuru::where('user_id', $guru->id)
            ->where('jadwal_id', $jadwal->id)
            ->where('tanggal', Carbon::now()->toDateString())
            ->first();

        if ($cek) {
            return back()->with('error', 'Anda sudah absen untuk jadwal ini hari ini.');
        }

        AbsensiGuru::create([
            'user_id' => $guru->id,
            'jadwal_id' => $jadwal->id,
            'tanggal' => Carbon::now()->toDateString(),
            'status' => 'Hadir',
            'keterangan' => 'Absen via guru',
        ]);

        return back()->with('success', 'Absensi berhasil dicatat!');
    }

    public function absensiDetail($id)
    {
        $guru = Auth::user();
        $jadwal = $this->jadwalMilikGuru($id);

        $absensi = AbsensiGuru::where('user_id', $guru->id)
            ->where('jadwal_id', $jadwal->id)
            ->where('tanggal', Carbon::now()->toDateString())
            ->first();

        $sekarang = Carbon::now();
        [$jadwal->status, $jadwal->warna] = $this->statusJadwalHariIni($jadwal, $sekarang);

        $sudah_absen = $absensi ? true : false;
        $pertemuans = Pertemuan::where('jadwal_id', $jadwal->id)->orderBy('pertemuan_ke', 'asc')->get();

        $kehadiranGuru = AbsensiGuru::where('user_id', $guru->id)
            ->where('jadwal_id', $jadwal->id)
            ->get()
            ->keyBy(fn (AbsensiGuru $absen) => Carbon::parse($absen->tanggal)->toDateString());

        foreach ($pertemuans as $pertemuan) {
            [$pertemuan->status, $pertemuan->warna] = $this->statusKehadiranPertemuan(
                $pertemuan->tanggal,
                $jadwal->waktu_mulai,
                $jadwal->waktu_selesai,
                $sekarang,
                $kehadiranGuru->has(Carbon::parse($pertemuan->tanggal)->toDateString())
            );
        }

        $pertemuanHariIni = $pertemuans->first(
            fn (Pertemuan $pertemuan) => Carbon::parse($pertemuan->tanggal)->isToday()
        );
        $hariIni = mb_strtolower($sekarang->locale('id')->isoFormat('dddd'));
        $bisaMulaiHariIni = ! $pertemuanHariIni
            && mb_strtolower(trim($jadwal->hari)) === $hariIni;

        return view('guru.absensi_detail', compact(
            'guru',
            'jadwal',
            'sudah_absen',
            'pertemuans',
            'bisaMulaiHariIni'
        ));
    }

    /**
     * Status kehadiran guru pada satu pertemuan: "Hadir" bila absensi
     * tercatat, "Tidak Hadir" bila pertemuan sudah berlalu tanpa absensi.
     *
     * @return array{0: string, 1: string}
     */
    private function statusKehadiranPertemuan(string $tanggal, string $mulai, string $selesai, Carbon $sekarang, bool $sudahAbsen): array
    {
        if ($sudahAbsen) {
            return ['Hadir', 'bg-success-subtle text-success'];
        }

        $awal = Carbon::parse($tanggal.' '.$mulai);
        $akhir = Carbon::parse($tanggal.' '.$selesai);

        if ($sekarang->between($awal, $akhir)) {
            return ['Belum Absen', 'bg-warning-subtle text-warning'];
        }

        if ($sekarang->lt($awal)) {
            return ['Belum Dimulai', 'bg-secondary-subtle text-secondary'];
        }

        return ['Tidak Hadir', 'bg-danger-subtle text-danger'];
    }

    /**
     * Status jadwal pada hari ini; jadwal di hari lain tidak boleh tampil
     * "Sedang Berlangsung" hanya karena jamnya kebetulan sama.
     *
     * @return array{0: string, 1: string}
     */
    private function statusJadwalHariIni(Jadwal $jadwal, Carbon $sekarang): array
    {
        $hariIni = mb_strtolower($sekarang->locale('id')->isoFormat('dddd'));

        if (mb_strtolower(trim($jadwal->hari)) !== $hariIni) {
            return ['Belum Dimulai', 'bg-danger-subtle text-danger'];
        }

        return $this->statusPertemuan(
            $sekarang->toDateString(),
            $jadwal->waktu_mulai,
            $jadwal->waktu_selesai,
            $sekarang
        );
    }

    // --- METHOD UNTUK KELOLA NILAI ---

    public function nilaiIndex()
    {
        $guru = Auth::user();
        $jadwals = Jadwal::where('guru', $guru->name)->get();

        return view('guru.nilai_index', compact('guru', 'jadwals'));
    }

    public function nilaiInput($id)
    {
        $guru = Auth::user();
        $jadwal = $this->jadwalMilikGuru($id);
        $santris = Santri::where('kelas', $jadwal->kelas)->get();
        $nilais = Nilai::where('jadwal_id', $jadwal->id)->get()->keyBy('santri_id');

        return view('guru.nilai_input', compact('guru', 'jadwal', 'santris', 'nilais'));
    }

    public function nilaiSimpan(Request $request, $id)
    {
        $jadwal = $this->jadwalMilikGuru($id);

        $validated = $request->validate([
            'nilai' => 'required|array',
            'nilai.*' => 'nullable|integer|min:0|max:100',
        ]);

        // Tolak santri yang bukan anggota kelas jadwal ini.
        $this->pastikanSantriKelas($jadwal, array_keys($validated['nilai']));

        DB::transaction(function () use ($jadwal, $validated) {
            foreach ($validated['nilai'] as $santri_id => $nilai) {
                Nilai::updateOrCreate(
                    ['santri_id' => $santri_id, 'jadwal_id' => $jadwal->id],
                    ['nilai' => $nilai]
                );
            }
        });

        return back()->with('success', 'Nilai berhasil disimpan!');
    }

    public function nilaiEdit($jadwal_id, $santri_id)
    {
        $guru = Auth::user();
        $jadwal = $this->jadwalMilikGuru($jadwal_id);
        $santri = $this->santriKelas($jadwal, $santri_id);
        $nilai = Nilai::where('jadwal_id', $jadwal->id)->where('santri_id', $santri->id)->first();

        return view('guru.nilai_edit', compact('guru', 'jadwal', 'santri', 'nilai'));
    }

    public function nilaiUpdate(Request $request, $jadwal_id, $santri_id)
    {
        $jadwal = $this->jadwalMilikGuru($jadwal_id);
        $santri = $this->santriKelas($jadwal, $santri_id);

        $request->validate([
            'nilai' => 'required|integer|min:0|max:100',
        ]);

        Nilai::updateOrCreate(
            ['jadwal_id' => $jadwal->id, 'santri_id' => $santri->id],
            ['nilai' => $request->nilai]
        );

        return redirect('/guru/nilai/'.$jadwal->id.'/input')->with('success', 'Nilai berhasil diupdate!');
    }

    // --- HELPER OTORISASI DATA GURU ---

    /**
     * Pastikan jadwal adalah milik guru yang sedang login.
     */
    private function jadwalMilikGuru($id): Jadwal
    {
        $jadwal = Jadwal::findOrFail($id);

        abort_unless($jadwal->guru === Auth::user()->name, 403,
            'Anda tidak berhak mengakses jadwal ini.');

        return $jadwal;
    }

    /**
     * Pastikan pertemuan benar-benar bagian dari jadwal tersebut.
     */
    private function pertemuanMilikJadwal(Jadwal $jadwal, $pertemuan_id): Pertemuan
    {
        $pertemuan = Pertemuan::findOrFail($pertemuan_id);

        abort_unless((int) $pertemuan->jadwal_id === (int) $jadwal->id, 404);

        return $pertemuan;
    }

    /**
     * Daftar ID santri (sebagai string) yang berada di kelas jadwal.
     */
    private function santriIdsKelas(Jadwal $jadwal): array
    {
        return Santri::where('kelas', $jadwal->kelas)
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();
    }

    /**
     * Tolak (422) jika ada santri di payload yang bukan anggota kelas jadwal.
     */
    private function pastikanSantriKelas(Jadwal $jadwal, array $santriIds): void
    {
        $allowed = $this->santriIdsKelas($jadwal);

        foreach ($santriIds as $santriId) {
            if (! in_array((string) $santriId, $allowed, true)) {
                abort(422, 'Terdapat santri yang bukan anggota kelas jadwal ini.');
            }
        }
    }

    /**
     * Ambil santri yang berada di kelas jadwal (404 jika tidak sesuai).
     */
    private function santriKelas(Jadwal $jadwal, $santri_id): Santri
    {
        return Santri::where('id', $santri_id)
            ->where('kelas', $jadwal->kelas)
            ->firstOrFail();
    }
}
