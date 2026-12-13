<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'kelas', 'status', 'qr_code'];

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }

    public function absensiSantri()
    {
        return $this->hasMany(AbsensiSantri::class);
    }
}