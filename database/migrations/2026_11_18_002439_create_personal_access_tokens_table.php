<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tabel ini sudah dibuat oleh migration 2026_11_09_132436_create_personal_access_tokens_table.
        // Tanpa guard ini, `php artisan migrate` di instalasi baru akan gagal karena
        // mencoba membuat tabel yang sama dua kali. Sengaja tidak mengubah skema/data yang ada.
        if (Schema::hasTable('personal_access_tokens')) {
            return;
        }

        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->morphs('tokenable');
            $table->text('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Sengaja tidak menghapus tabel: tabel dimiliki oleh migration
        // 2026_11_09_132436_create_personal_access_tokens_table.
    }
};
