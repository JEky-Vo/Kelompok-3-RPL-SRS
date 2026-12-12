<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'booking';

    protected $fillable = [
        'kode_booking', 'penumpang_id', 'jadwal_id', 'harga',
    ];

    public function penumpang()
    {
        return $this->belongsTo(Penumpang::class);
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }
}
