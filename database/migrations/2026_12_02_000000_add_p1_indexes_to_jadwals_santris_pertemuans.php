<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan index non-unique P1 untuk mempercepat query jadwal,
     * daftar santri per kelas, dan daftar pertemuan per jadwal.
     */
    public function up(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            $table->index(['guru', 'hari'], 'jadwals_guru_hari_index');
            $table->index(['kelas', 'hari'], 'jadwals_kelas_hari_index');
        });

        Schema::table('santris', function (Blueprint $table) {
            $table->index(['kelas', 'status', 'nama'], 'santris_kelas_status_nama_index');
        });

        Schema::table('pertemuans', function (Blueprint $table) {
            $table->index(['jadwal_id', 'pertemuan_ke'], 'pertemuans_jadwal_pertemuan_index');
        });
    }

    /**
     * Hapus index yang ditambahkan pada up().
     */
    public function down(): void
    {
        // Composite index pertemuans saat ini menopang foreign key jadwal_id.
        // Sediakan kembali index tunggal sebelum composite dihapus agar rollback
        // tidak ditolak MySQL dengan error "needed in a foreign key constraint".
        if (! Schema::hasIndex('pertemuans', 'pertemuans_jadwal_id_foreign')) {
            Schema::table('pertemuans', function (Blueprint $table) {
                $table->index('jadwal_id', 'pertemuans_jadwal_id_foreign');
            });
        }

        Schema::table('pertemuans', function (Blueprint $table) {
            $table->dropIndex('pertemuans_jadwal_pertemuan_index');
        });

        Schema::table('santris', function (Blueprint $table) {
            $table->dropIndex('santris_kelas_status_nama_index');
        });

        Schema::table('jadwals', function (Blueprint $table) {
            $table->dropIndex('jadwals_kelas_hari_index');
            $table->dropIndex('jadwals_guru_hari_index');
        });
    }
};
