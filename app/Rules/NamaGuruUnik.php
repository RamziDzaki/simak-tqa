<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Pastikan nama guru unik tanpa migrasi/unique index.
 *
 * Perbandingan mengabaikan besar/kecil huruf dan spasi berlebih,
 * termasuk non-breaking space. Guru nonaktif tetap dihitung karena
 * namanya masih bisa dipakai oleh jadwal lama.
 */
class NamaGuruUnik implements ValidationRule
{
    public function __construct(private ?int $abaikanId = null)
    {
    }

    /**
     * Bentuk nama untuk perbandingan.
     */
    public static function normalisasi(?string $nama): string
    {
        $rapi = self::rapikan($nama);

        return mb_strtolower($rapi, 'UTF-8');
    }

    /**
     * Bentuk nama yang disimpan: spasi dirapikan, huruf tidak diubah.
     */
    public static function rapikan(?string $nama): string
    {
        return preg_replace('/[\s\x{00A0}]+/u', ' ', trim((string) $nama)) ?? '';
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $target = self::normalisasi(is_string($value) ? $value : (string) $value);

        $bentrok = User::query()
            ->where('role', 'guru')
            ->when($this->abaikanId !== null, fn ($query) => $query->where('id', '!=', $this->abaikanId))
            ->pluck('name')
            ->first(fn ($nama) => self::normalisasi($nama) === $target);

        if ($bentrok !== null) {
            $fail('Nama guru "'.$bentrok.'" sudah dipakai. Nama guru harus unik.');
        }
    }
}
