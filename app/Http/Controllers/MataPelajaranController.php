<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $mapels = MataPelajaran::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('nama', 'like', '%'.$request->query('q').'%');
            })
            ->get();

        return view('admin.mata_pelajaran', compact('mapels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('mata_pelajarans', 'nama')],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'string', 'max:255'],
        ], [
            'nama.required' => 'Nama mata pelajaran wajib diisi.',
            'nama.string' => 'Nama mata pelajaran harus berupa teks.',
            'nama.max' => 'Nama mata pelajaran maksimal 255 karakter.',
            'nama.unique' => 'Nama mata pelajaran sudah digunakan. Silakan gunakan nama lain.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        MataPelajaran::create($validated);

        return redirect('/admin/mata-pelajaran')->with('success', 'Mata Pelajaran berhasil ditambahkan!');
    }

    // TAMBAHAN: FUNGSI UNTUK MENAMPILKAN HALAMAN EDIT
    public function edit(string $id)
    {
        $mapel = MataPelajaran::findOrFail($id);

        return view('admin.edit_mata_pelajaran', compact('mapel'));
    }

    // TAMBAHAN: FUNGSI UNTUK MENYIMPAN PERUBAHAN (UPDATE)
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('mata_pelajarans', 'nama')->ignore($id)],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'string', 'max:255'],
        ], [
            'nama.required' => 'Nama mata pelajaran wajib diisi.',
            'nama.string' => 'Nama mata pelajaran harus berupa teks.',
            'nama.max' => 'Nama mata pelajaran maksimal 255 karakter.',
            'nama.unique' => 'Nama mata pelajaran sudah digunakan. Silakan gunakan nama lain.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        $mapel = MataPelajaran::findOrFail($id);

        // Jangan izinkan rename selama nama lama masih dipakai agar referensi tidak yatim.
        if ($validated['nama'] !== $mapel->nama) {
            $jumlahJadwal = Jadwal::where('mata_pelajaran', $mapel->nama)->count();
            $jumlahGuru = User::where('role', 'guru')
                ->where('mata_pelajaran', $mapel->nama)
                ->count();

            if ($jumlahJadwal > 0 || $jumlahGuru > 0) {
                return back()->with(
                    'error',
                    'Nama mata pelajaran "'.$mapel->nama.'" tidak dapat diubah karena masih digunakan oleh '
                    .$jumlahJadwal.' jadwal dan '.$jumlahGuru.' guru. '
                    .'Ubah data terkait terlebih dahulu.'
                );
            }
        }

        $mapel->update($validated);

        return redirect('/admin/mata-pelajaran')->with('success', 'Mata Pelajaran berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        $mapel = MataPelajaran::findOrFail($id);

        $jumlahJadwal = Jadwal::where('mata_pelajaran', $mapel->nama)->count();
        $jumlahGuru = User::where('role', 'guru')
            ->where('mata_pelajaran', $mapel->nama)
            ->count();

        if ($jumlahJadwal > 0 || $jumlahGuru > 0) {
            return back()->with(
                'error',
                'Mata pelajaran "'.$mapel->nama.'" tidak dapat dihapus karena masih digunakan oleh '
                .$jumlahJadwal.' jadwal dan '.$jumlahGuru.' guru. '
                .'Pindahkan atau hapus data terkait terlebih dahulu.'
            );
        }

        $mapel->delete();

        return redirect('/admin/mata-pelajaran')->with('success', 'Mata Pelajaran berhasil dihapus!');
    }
}
