<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DataAwalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin (2 akun)
        $admins = [
            ['name' => 'Admin TQA', 'email' => 'admin@tqa.com'],
            ['name' => 'Admin 2',   'email' => 'ramzidzaki27@gmail.com'], 
        ];

        foreach ($admins as $admin) {
            User::updateOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'],
                    'password' => Hash::make('GantiPasswordIni123'),
                    'role' => 'admin',
                    'status' => 'Aktif',
                    'jenis_kelamin' => 'laki-laki',
                ]
            );
        }

        // 2. Kelas
        foreach (['KELAS A', 'KELAS B', 'KELAS C'] as $nama) {
            Kelas::updateOrCreate(
                ['nama_kelas' => $nama],
                ['ruangan' => 'R1', 'kapasitas' => 30, 'status' => 'Tersedia']
            );
        }

        // 3. Santri contoh di KELAS C
        foreach (['Ahmad Fauzi', 'Budi Santoso', 'Citra Dewi'] as $nama) {
            Santri::updateOrCreate(
                ['nama' => $nama],
                ['kelas' => 'KELAS C', 'status' => 'Aktif']
            );
        }
    }
}