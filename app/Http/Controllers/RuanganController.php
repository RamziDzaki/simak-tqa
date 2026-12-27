<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Ruangan;
use App\Models\Kelas;

class RuanganController extends Controller
{
    public function index()
    {
        // Daftar ruangan sekarang ada di tab Ruangan pada halaman Kelola Kelas.
        // reflash() menjaga pesan sukses/error tetap tampil setelah dialihkan.
        session()->reflash();

        return redirect('/admin/kelas?tab=ruangan');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ruangan' => ['required', 'string', 'max:255', Rule::unique('ruangans', 'nama_ruangan')],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:255'],
        ], [
            'nama_ruangan.required' => 'Nama ruangan wajib diisi.',
            'nama_ruangan.string' => 'Nama ruangan harus berupa teks.',
            'nama_ruangan.max' => 'Nama ruangan maksimal 255 karakter.',
            'nama_ruangan.unique' => 'Nama ruangan sudah digunakan. Silakan gunakan nama lain.',
            'keterangan.string' => 'Keterangan harus berupa teks.',
            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        Ruangan::create($validated);

        return redirect('/admin/ruangan')->with('success', 'Ruangan berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $ruangan = Ruangan::findOrFail($id);
        return view('admin.edit_ruangan', compact('ruangan'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_ruangan' => ['required', 'string', 'max:255', Rule::unique('ruangans', 'nama_ruangan')->ignore($id)],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:255'],
        ], [
            'nama_ruangan.required' => 'Nama ruangan wajib diisi.',
            'nama_ruangan.string' => 'Nama ruangan harus berupa teks.',
            'nama_ruangan.max' => 'Nama ruangan maksimal 255 karakter.',
            'nama_ruangan.unique' => 'Nama ruangan sudah digunakan. Silakan gunakan nama lain.',
            'keterangan.string' => 'Keterangan harus berupa teks.',
            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        $ruangan = Ruangan::findOrFail($id);

        // Jangan izinkan rename selama nama lama masih dipakai agar referensi tidak yatim.
        if ($validated['nama_ruangan'] !== $ruangan->nama_ruangan) {
            $jumlahKelas = Kelas::where('ruangan', $ruangan->nama_ruangan)->count();

            if ($jumlahKelas > 0) {
                return back()->with(
                    'error',
                    'Nama ruangan "'.$ruangan->nama_ruangan.'" tidak dapat diubah karena masih digunakan oleh '
                    .$jumlahKelas.' kelas. Ubah data terkait terlebih dahulu.'
                );
            }
        }

        $ruangan->update($validated);

        return redirect('/admin/ruangan')->with('success', 'Ruangan berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        $ruangan = Ruangan::findOrFail($id);

        $jumlahKelas = Kelas::where('ruangan', $ruangan->nama_ruangan)->count();

        if ($jumlahKelas > 0) {
            return back()->with(
                'error',
                'Ruangan "'.$ruangan->nama_ruangan.'" tidak dapat dihapus karena masih digunakan oleh '
                .$jumlahKelas.' kelas. Pindahkan atau ubah ruangan kelas tersebut terlebih dahulu.'
            );
        }

        $ruangan->delete();

        return redirect('/admin/ruangan')->with('success', 'Ruangan berhasil dihapus!');
    }
}