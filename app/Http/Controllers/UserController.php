<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Santri;
use App\Models\Kelas;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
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

        $data = $query->get();

        $kelasList = Kelas::orderBy('nama_kelas')->get()->unique('nama_kelas');

        return view('admin.user', compact('data', 'tab', 'kelasList'));
    }

    public function store(Request $request)
    {
        $tab = $request->input('tab', 'santri');

        if ($tab == 'santri') {
            $request->validate([
                'nama'   => 'required|string|max:100',
                'kelas'  => 'required|exists:kelas,nama_kelas',
                'status' => ['nullable', Rule::in(config('simak.status'))],
            ]);
            Santri::create($request->only('nama', 'kelas', 'status'));
        } else {
            $request->validate([
                'name'           => 'required|string|max:100',
                'email'          => 'required|email|unique:users',
                'password'       => 'required',
                'jenis_kelamin'  => ['nullable', Rule::in(array_keys(config('simak.jenis_kelamin')))],
                'mata_pelajaran' => ['nullable', Rule::in(config('simak.mata_pelajaran'))],
                'status'         => ['nullable', Rule::in(config('simak.status'))],
            ]);
            User::create([
                'name' => $request->name,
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
        
        if ($tab == 'santri') {
            $item = Santri::findOrFail($id);
        } else {
            $item = User::findOrFail($id);
        }

        return view('admin.edit_user', compact('item', 'tab'));
    }

    // TAMBAHAN: FUNGSI UNTUK MENYIMPAN PERUBAHAN (UPDATE)
    public function update(Request $request, $id)
    {
        $tab = $request->input('tab', 'santri');

        if ($tab == 'santri') {
            $item = Santri::findOrFail($id);
            $item->update($request->only('nama', 'kelas', 'status'));
        } else {
            $item = User::findOrFail($id);
            
            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'jenis_kelamin' => $request->jenis_kelamin,
                'status' => $request->status,
            ];

            // Update password hanya jika diisi
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            if ($tab == 'guru') {
                $data['nip_nik'] = $request->nip_nik;
                $data['mata_pelajaran'] = $request->mata_pelajaran;
            }

            $item->update($data);
        }

        return redirect('/admin/user?tab=' . $tab)->with('success', 'Data berhasil diupdate!');
    }

    public function destroy($id, Request $request)
    {
        $tab = $request->query('tab', 'santri');
        if ($tab == 'santri') {
            Santri::findOrFail($id)->delete();
        } else {
            User::findOrFail($id)->delete();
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

    // Buat URL publik untuk scan QR
    $url = url('/absensi/scan/' . $santri->qr_code);

    // Generate QR Code
    $qrCode = QrCode::size(300)->generate($url);

    return view('admin.qr_santri', compact('santri', 'qrCode'));
}
}