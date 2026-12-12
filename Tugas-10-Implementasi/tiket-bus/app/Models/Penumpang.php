<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penumpang extends Model
{
    protected $table = 'penumpang';

    protected $fillable = [
        'nama_lengkap', 'nik', 'no_telepon',
        'jenis_kelamin', 'kota_domisili',
    ];

    // satu penumpang punya satu booking (1 ke 1)
    public function booking()
    {
        return $this->hasOne(Booking::class);
    }

    // NFR-8: tampilkan hanya 4 digit terakhir NIK
    public function nikTersamar()
    {
        return str_repeat('*', 12) . substr($this->nik, -4);
    }
}
