<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Santri;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\AbsensiGuru;
use App\Models\AbsensiSantri;
use App\Models\Nilai;
use App\Rules\NamaGuruUnik;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
class UserController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'santri');

        $q = $request->query('q');
        $kelas = $request->query('kelas');
        $status = $request->query('status');

        if ($tab == 'santri') {
            $query = Santri::query();

            if ($q) {
                $query->where('nama', 'like', '%' . $q . '%');
            }
            if ($kelas) {
                $query->where('kelas', $kelas);
            }
        } else {
            $query = User::where('role', $tab == 'admin' ? 'admin' : 'guru');

            if ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', '%' . $q . '%')
                        ->orWhere('email', 'like', '%' . $q . '%');
                });
            }
        }

        if ($status) {
            $query->where('status', $status);
        }

        $data = $query->orderBy('id')->paginate(6)->withQueryString();

        $kelasList = Kelas::orderBy('nama_kelas')->get()->unique('nama_kelas');

        return view('admin.user', compact('data', 'tab', 'kelasList'));
    }

    public function store(Request $request)
    {
        $tab = $request->input('tab', 'santri');
        $this->pastikanTabValid($tab);

        if ($tab == 'santri') {
            $request->validate([
                'nama'   => 'required|string|max:100',
                'kelas'  => 'required|exists:kelas,nama_kelas',
                'status' => ['nullable', Rule::in(config('simak.status'))],
            ], [
                'nama.required' => 'Nama santri wajib diisi.',
                'nama.string' => 'Nama santri harus berupa teks.',
                'nama.max' => 'Nama santri maksimal 100 karakter.',
                'kelas.required' => 'Kelas wajib dipilih.',
                'kelas.exists' => 'Kelas yang dipilih tidak terdaftar. Pilih kelas yang tersedia.',
                'status.in' => 'Status tidak valid. Pilih Aktif atau Nonaktif.',
            ]);
            DB::transaction(function () use ($request) {
                $kelas = Kelas::where('nama_kelas', $request->input('kelas'))
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->pastikanKapasitasKelas($kelas);

                Santri::create($request->only('nama', 'kelas', 'status'));
            });
        } else {
            $nameRules = ['required', 'string', 'max:100'];

            if ($tab === 'guru') {
                $nameRules[] = new NamaGuruUnik();
            }

            $request->validate([
                'name'           => $nameRules,
                'email'          => 'required|email|unique:users',
                'password'       => 'required',
                'jenis_kelamin'  => ['nullable', Rule::in(array_keys(config('simak.jenis_kelamin')))],
                'mata_pelajaran' => ['nullable', Rule::in(config('simak.mata_pelajaran'))],
                'status'         => ['nullable', Rule::in(config('simak.status'))],
            ], [
                'name.required' => 'Nama lengkap wajib diisi.',
                'name.string' => 'Nama lengkap harus berupa teks.',
                'name.max' => 'Nama lengkap maksimal 100 karakter.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah digunakan oleh pengguna lain.',
                'password.required' => 'Password wajib diisi.',
                'jenis_kelamin.in' => 'Jenis kelamin tidak valid.',
                'mata_pelajaran.in' => 'Mata pelajaran tidak valid.',
                'status.in' => 'Status tidak valid. Pilih Aktif atau Nonaktif.',
            ]);
            User::create([
                'name' => $tab === 'guru' ? NamaGuruUnik::rapikan($request->name) : $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $tab,
                'nip_nik' => $request->nip_nik,
                'mata_pelajaran' => $request->mata_pelajaran,
                'jenis_kelamin' => $request->jenis_kelamin,
                'status' => $request->status ?? 'Aktif',
            ]);
        }

        return redirect('/admin/user?tab=' . $tab)->with('success', 'Data berhasil ditambahkan!');
    }

    // TAMBAHAN: FUNGSI UNTUK MENAMPILKAN HALAMAN EDIT
    public function edit($id, Request $request)
    {
        $tab = $request->query('tab', 'santri');
        $this->pastikanTabValid($tab);

        if ($tab == 'santri') {
            $item = Santri::findOrFail($id);
        } else {
            $item = User::findOrFail($id);
        }

        $this->pastikanTabCocok($tab, $item);

        return view('admin.edit_user', compact('item', 'tab'));
    }

    // TAMBAHAN: FUNGSI UNTUK MENYIMPAN PERUBAHAN (UPDATE)
    public function update(Request $request, $id)
    {
        $tab = $request->input('tab', 'santri');
        $this->pastikanTabValid($tab);

        if ($tab == 'santri') {
            $validated = $request->validate([
                'nama' => ['required', 'string', 'max:100'],
                'kelas' => ['required', 'exists:kelas,nama_kelas'],
                'status' => ['required', Rule::in(config('simak.status'))],
            ], [
                'nama.required' => 'Nama santri wajib diisi.',
                'nama.string' => 'Nama santri harus berupa teks.',
                'nama.max' => 'Nama santri maksimal 100 karakter.',
                'kelas.required' => 'Kelas wajib dipilih.',
                'kelas.exists' => 'Kelas yang dipilih tidak terdaftar. Pilih kelas yang tersedia.',
                'status.required' => 'Status wajib dipilih.',
                'status.in' => 'Status tidak valid. Pilih Aktif atau Nonaktif.',
            ]);

            $item = Santri::findOrFail($id);
            $this->pastikanTabCocok($tab, $item);

            if ($validated['kelas'] === $item->kelas) {
                $item->update($validated);
            } else {
                DB::transaction(function () use ($validated, $item) {
                    $kelas = Kelas::where('nama_kelas', $validated['kelas'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    $this->pastikanKapasitasKelas($kelas);

                    $item->update($validated);
                });
            }
        } else {
            $item = User::findOrFail($id);
            $this->pastikanTabCocok($tab, $item);

            $nameRules = ['required', 'string', 'max:100'];

            if ($item->role === 'guru') {
                $nameRules[] = new NamaGuruUnik($item->id);
            }

            $validated = $request->validate([
                'name' => $nameRules,
                'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
                'jenis_kelamin' => ['nullable', Rule::in(array_keys(config('simak.jenis_kelamin')))],
                'status' => ['required', Rule::in(config('simak.status'))],
                'nip_nik' => ['nullable', 'string', 'max:255'],
                'mata_pelajaran' => ['nullable', Rule::in(config('simak.mata_pelajaran'))],
                'password' => ['nullable', 'string'],
            ], [
                'name.required' => 'Nama lengkap wajib diisi.',
                'name.string' => 'Nama lengkap harus berupa teks.',
                'name.max' => 'Nama lengkap maksimal 100 karakter.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.max' => 'Email maksimal 255 karakter.',
                'email.unique' => 'Email sudah digunakan oleh pengguna lain.',
                'jenis_kelamin.in' => 'Jenis kelamin tidak valid.',
                'status.required' => 'Status wajib dipilih.',
                'status.in' => 'Status tidak valid. Pilih Aktif atau Nonaktif.',
                'nip_nik.max' => 'NIP/NIK maksimal 255 karakter.',
                'mata_pelajaran.in' => 'Mata pelajaran tidak valid.',
                'password.string' => 'Password harus berupa teks.',
            ]);

            // Nama guru: rapikan spasi hanya saat nama benar-benar berubah.
            if ($item->role === 'guru') {
                $namaTersimpan = NamaGuruUnik::normalisasi($item->name);
                $namaMasuk = NamaGuruUnik::normalisasi($validated['name']);

                if ($namaMasuk === $namaTersimpan) {
                    // Bukan perubahan nama; jangan sentuh nama yang tersimpan.
                    $validated['name'] = $item->name;
                } else {
                    $validated['name'] = NamaGuruUnik::rapikan($validated['name']);

                    // Nama guru yang masih dipakai jadwal tidak boleh diubah agar referensi tidak yatim.
                    $jumlahJadwal = Jadwal::where('guru', $item->name)->count();

                    if ($jumlahJadwal > 0) {
                        return back()->with(
                            'error',
                            'Nama guru "'.$item->name.'" tidak dapat diubah karena masih digunakan oleh '
                            .$jumlahJadwal.' jadwal. Ubah data terkait terlebih dahulu.'
                        );
                    }
                }
            }

            // Update password hanya jika diisi
            if ($request->filled('password')) {
                $validated['password'] = Hash::make($validated['password']);
            } else {
                unset($validated['password']);
            }

            // NIP/NIK dan mata pelajaran hanya relevan untuk guru
            if ($tab !== 'guru') {
                unset($validated['nip_nik'], $validated['mata_pelajaran']);
            }

            $item->update($validated);
        }

        return redirect('/admin/user?tab=' . $tab)->with('success', 'Data berhasil diupdate!');
    }

    /**
     * Tolak tab selain santri/guru/admin agar nilai tab tidak bisa
     * dipakai untuk membuat role di luar daftar yang diizinkan.
     */
    private function pastikanTabValid($tab): void
    {
        if (! is_string($tab) || ! in_array($tab, ['santri', 'guru', 'admin'], true)) {
            throw ValidationException::withMessages([
                'tab' => 'Jenis data tidak valid. Pilih santri, guru, atau admin.',
            ]);
        }
    }

    /**
     * Tolak tab yang tidak sesuai dengan jenis/role data yang diubah atau
     * dihapus. Contoh: tab=guru untuk akun admin, atau sebaliknya.
     */
    private function pastikanTabCocok(string $tab, $item): void
    {
        $cocok = match ($tab) {
            'santri' => $item instanceof Santri,
            'guru', 'admin' => $item instanceof User && $item->role === $tab,
            default => false,
        };

        if (! $cocok) {
            abort(404, 'Data tidak sesuai dengan tab yang dipilih.');
        }
    }

    /**
     * Pastikan kelas tujuan masih memiliki slot sebelum santri disimpan.
     */
    private function pastikanKapasitasKelas(Kelas $kelas): void
    {
        $terisi = Santri::where('kelas', $kelas->nama_kelas)->count();

        if ($terisi >= $kelas->kapasitas) {
            throw ValidationException::withMessages([
                'kelas' => 'Kelas "'.$kelas->nama_kelas.'" sudah penuh (kapasitas '
                    .$kelas->kapasitas.' santri). Pilih kelas lain atau tambah kapasitas kelas terlebih dahulu.',
            ]);
        }
    }

    public function destroy($id, Request $request)
    {
        $tab = $request->query('tab', 'santri');
        $this->pastikanTabValid($tab);

        if ($tab == 'santri') {
            $santri = Santri::findOrFail($id);
            $this->pastikanTabCocok($tab, $santri);

            $jumlahAbsensi = AbsensiSantri::where('santri_id', $santri->id)->count();
            $jumlahNilai = Nilai::where('santri_id', $santri->id)->count();

            if ($jumlahAbsensi > 0 || $jumlahNilai > 0) {
                return back()->with(
                    'error',
                    'Data santri "'.$santri->nama.'" tidak dapat dihapus karena sudah memiliki '
                    .$jumlahAbsensi.' absensi dan '.$jumlahNilai.' nilai. '
                    .'Ubah status santri menjadi Nonaktif agar riwayat absensi dan nilainya tetap tersimpan.'
                );
            }

            $santri->delete();
        } else {
            $user = User::findOrFail($id);
            $this->pastikanTabCocok($tab, $user);

            // Cegah penghapusan guru yang masih memiliki jadwal agar tidak menjadi data yatim.
            if ($user->role === 'guru' && Jadwal::where('guru', $user->name)->exists()) {
                return back()->with(
                    'error',
                    'Data guru "'.$user->name.'" tidak dapat dihapus karena masih memiliki jadwal. '
                    .'Hapus atau pindahkan jadwal tersebut terlebih dahulu.'
                );
            }

            // Absensi guru ikut terhapus jika user dihapus, jadi simpan riwayatnya.
            $jumlahAbsensiGuru = AbsensiGuru::where('user_id', $user->id)->count();

            if ($jumlahAbsensiGuru > 0) {
                return back()->with(
                    'error',
                    'Data pengguna "'.$user->name.'" tidak dapat dihapus karena sudah memiliki '
                    .$jumlahAbsensiGuru.' absensi guru. Ubah status menjadi Nonaktif agar riwayatnya tetap tersimpan.'
                );
            }

            $user->delete();
        }

        return redirect('/admin/user?tab=' . $tab)->with('success', 'Data berhasil dihapus!');
    }
public function showQr($id)
{
    // Cari data santri
    $santri = Santri::findOrFail($id);

    // Buat kode unik jika belum tersedia
    if (!$santri->qr_code) {
        $santri->qr_code = 'SANTRI-' . str_pad($santri->id, 5, '0', STR_PAD_LEFT);
        $santri->save();
    }

    // Isi QR berupa kode mentah (SANTRI-xxxxx). Pemindai guru tetap
    // menerima QR lama yang berisi URL.
    $qrCode = QrCode::size(300)->generate($santri->qr_code);

    return view('admin.qr_santri', compact('santri', 'qrCode'));
}
}