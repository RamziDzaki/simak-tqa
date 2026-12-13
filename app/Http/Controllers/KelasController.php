<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\Santri;
use App\Models\Ruangan;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::all();

        // Hitung jumlah santri pada setiap kelas
        foreach ($kelas as $k) {
            $k->jumlah_santri = Santri::where(
                'kelas',
                $k->nama_kelas
            )->count();
        }

        // Ambil data ruangan untuk pilihan form kelas
        $ruangans = Ruangan::all();

        return view('admin.kelas', compact('kelas', 'ruangans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:255', Rule::unique('kelas', 'nama_kelas')],
            'ruangan' => ['nullable', 'exists:ruangans,nama_ruangan'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'string', 'max:255'],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.string' => 'Nama kelas harus berupa teks.',
            'nama_kelas.max' => 'Nama kelas maksimal 255 karakter.',
            'nama_kelas.unique' => 'Nama kelas sudah digunakan. Silakan gunakan nama lain.',
            'ruangan.exists' => 'Ruangan yang dipilih tidak terdaftar. Pilih ruangan yang tersedia.',
            'kapasitas.required' => 'Kapasitas wajib diisi.',
            'kapasitas.integer' => 'Kapasitas harus berupa angka bulat.',
            'kapasitas.min' => 'Kapasitas minimal 1.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        Kelas::create($validated);

        return redirect('/admin/kelas')
            ->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        $ruangans = Ruangan::all();

        return view('admin.edit_kelas', compact('kelas', 'ruangans'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:255', Rule::unique('kelas', 'nama_kelas')->ignore($id)],
            'ruangan' => ['nullable', 'exists:ruangans,nama_ruangan'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'string', 'max:255'],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.string' => 'Nama kelas harus berupa teks.',
            'nama_kelas.max' => 'Nama kelas maksimal 255 karakter.',
            'nama_kelas.unique' => 'Nama kelas sudah digunakan. Silakan gunakan nama lain.',
            'ruangan.exists' => 'Ruangan yang dipilih tidak terdaftar. Pilih ruangan yang tersedia.',
            'kapasitas.required' => 'Kapasitas wajib diisi.',
            'kapasitas.integer' => 'Kapasitas harus berupa angka bulat.',
            'kapasitas.min' => 'Kapasitas minimal 1.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        $kelas = Kelas::findOrFail($id);

        $jumlahSantri = Santri::where('kelas', $kelas->nama_kelas)->count();

        if ((int) $validated['kapasitas'] < $jumlahSantri) {
            throw ValidationException::withMessages([
                'kapasitas' => 'Kapasitas tidak boleh lebih kecil dari jumlah santri saat ini ('
                    .$jumlahSantri.' santri, termasuk yang berstatus Nonaktif). Pindahkan santri ke kelas lain '
                    .'terlebih dahulu, lalu ubah kapasitas kelas.',
            ]);
        }

        // Jangan izinkan rename selama nama lama masih dipakai agar referensi tidak yatim.
        if ($validated['nama_kelas'] !== $kelas->nama_kelas) {
            $jumlahJadwal = Jadwal::where('kelas', $kelas->nama_kelas)->count();
            $jumlahSantri = Santri::where('kelas', $kelas->nama_kelas)->count();

            if ($jumlahJadwal > 0 || $jumlahSantri > 0) {
                return back()->with(
                    'error',
                    'Nama kelas "'.$kelas->nama_kelas.'" tidak dapat diubah karena masih digunakan oleh '
                    .$jumlahJadwal.' jadwal dan '.$jumlahSantri.' santri. '
                    .'Ubah data terkait terlebih dahulu.'
                );
            }
        }

        $kelas->update($validated);

        return redirect('/admin/kelas')
            ->with('success', 'Kelas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);

        $jumlahJadwal = Jadwal::where('kelas', $kelas->nama_kelas)->count();
        $jumlahSantri = Santri::where('kelas', $kelas->nama_kelas)->count();

        if ($jumlahJadwal > 0 || $jumlahSantri > 0) {
            return back()->with(
                'error',
                'Kelas "'.$kelas->nama_kelas.'" tidak dapat dihapus karena masih digunakan oleh '
                .$jumlahJadwal.' jadwal dan '.$jumlahSantri.' santri. '
                .'Pindahkan atau hapus data terkait terlebih dahulu.'
            );
        }

        $kelas->delete();

        return redirect('/admin/kelas')
            ->with('success', 'Kelas berhasil dihapus!');
    }
}
