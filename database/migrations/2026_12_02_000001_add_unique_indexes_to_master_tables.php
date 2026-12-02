<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan unique index pada kolom nama master data agar
     * duplikasi nama tidak dapat terjadi di level database.
     */
    public function up(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->unique('nama_kelas', 'kelas_nama_kelas_unique');
        });

        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->unique('nama', 'mata_pelajarans_nama_unique');
        });

        Schema::table('ruangans', function (Blueprint $table) {
            $table->unique('nama_ruangan', 'ruangans_nama_ruangan_unique');
        });
    }

    /**
     * Hapus ketiga unique index dengan urutan terbalik dari up().
     */
    public function down(): void
    {
        Schema::table('ruangans', function (Blueprint $table) {
            $table->dropUnique('ruangans_nama_ruangan_unique');
        });

        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->dropUnique('mata_pelajarans_nama_unique');
        });

        Schema::table('kelas', function (Blueprint $table) {
            $table->dropUnique('kelas_nama_kelas_unique');
        });
    }
};
