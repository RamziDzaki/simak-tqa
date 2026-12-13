<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Satu santri hanya boleh memiliki satu baris absensi per pertemuan.
     * Unique index menjadi pengaman terakhir terhadap race condition
     * (mis. QR di-scan dua kali atau bersamaan dengan input manual).
     */
    public function up(): void
    {
        Schema::table('absensi_santris', function (Blueprint $table) {
            $table->unique(
                ['pertemuan_id', 'santri_id'],
                'absensi_santris_pertemuan_santri_unique'
            );
        });
    }

    /**
     * Hapus unique index. Composite index ini menopang foreign key
     * pertemuan_id, sehingga index tunggal FK harus dibuat ulang lebih
     * dahulu agar rollback tidak ditolak MySQL (pola Fase 2D-2).
     */
    public function down(): void
    {
        if (! Schema::hasIndex('absensi_santris', 'absensi_santris_pertemuan_id_foreign')) {
            Schema::table('absensi_santris', function (Blueprint $table) {
                $table->index('pertemuan_id', 'absensi_santris_pertemuan_id_foreign');
            });
        }

        Schema::table('absensi_santris', function (Blueprint $table) {
            $table->dropUnique('absensi_santris_pertemuan_santri_unique');
        });
    }
};
