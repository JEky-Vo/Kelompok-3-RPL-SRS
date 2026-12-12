<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    protected $fillable = [
        'nama_po', 'kota_asal', 'kota_tujuan',
        'tanggal', 'jam_berangkat', 'harga',
    ];

    // satu jadwal punya banyak booking (1 ke 0..*)
    public function booking()
    {
        return $this->hasMany(Booking::class);
    }
}
