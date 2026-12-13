<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\Penumpang;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Aman dijalankan berulang: data yang sudah ada tidak digandakan.
    public function run(): void
    {
        // Akun petugas. Kata sandi dari variabel DEMO_PASSWORD (bawaan: petugas123).
        // Model User meng-hash kata sandi otomatis (NFR-10).
        $petugas = User::firstOrNew(['username' => 'petugas1']);
        $petugas->nama_lengkap = 'Budi Santoso';
        $petugas->password = env('DEMO_PASSWORD', 'petugas123');
        $petugas->save();

        // Jadwal contoh (data fiktif), tanggal relatif terhadap hari ini
        $jadwal1 = Jadwal::firstOrCreate(
            ['nama_po' => 'PO Maju Contoh', 'kota_asal' => 'Jakarta', 'kota_tujuan' => 'Bandung'],
            ['tanggal' => now()->addDays(7)->toDateString(), 'jam_berangkat' => '08:00', 'harga' => 120000]
        );

        $jadwal2 = Jadwal::firstOrCreate(
            ['nama_po' => 'PO Contoh Trans', 'kota_asal' => 'Jakarta', 'kota_tujuan' => 'Cirebon'],
            ['tanggal' => now()->addDays(8)->toDateString(), 'jam_berangkat' => '09:30', 'harga' => 95000]
        );

        Jadwal::firstOrCreate(
            ['nama_po' => 'PO Sinar Contoh', 'kota_asal' => 'Jakarta', 'kota_tujuan' => 'Semarang'],
            ['tanggal' => now()->addDays(9)->toDateString(), 'jam_berangkat' => '19:00', 'harga' => 250000]
        );

        Jadwal::firstOrCreate(
            ['nama_po' => 'PO Maju Contoh', 'kota_asal' => 'Bandung', 'kota_tujuan' => 'Yogyakarta'],
            ['tanggal' => now()->addDays(10)->toDateString(), 'jam_berangkat' => '20:30', 'harga' => 220000]
        );

        Jadwal::firstOrCreate(
            ['nama_po' => 'PO Contoh Trans', 'kota_asal' => 'Cirebon', 'kota_tujuan' => 'Surabaya'],
            ['tanggal' => now()->addDays(10)->toDateString(), 'jam_berangkat' => '18:00', 'harga' => 230000]
        );

        // Dua penumpang dan dua booking (sama dengan object diagram)
        $andi = Penumpang::firstOrCreate(
            ['nik' => '3200000000000001'],
            ['nama_lengkap' => 'Andi Pratama', 'no_telepon' => '081200000001',
             'jenis_kelamin' => 'Laki-laki', 'kota_domisili' => 'Bogor']
        );

        $sari = Penumpang::firstOrCreate(
            ['nik' => '3200000000000002'],
            ['nama_lengkap' => 'Sari Lestari', 'no_telepon' => '081200000002',
             'jenis_kelamin' => 'Perempuan', 'kota_domisili' => 'Depok']
        );

        // Harga booking disalin dari jadwal saat booking dibuat (BR-3)
        Booking::firstOrCreate(
            ['kode_booking' => 'BK-20261125-001'],
            ['penumpang_id' => $andi->id, 'jadwal_id' => $jadwal1->id, 'harga' => $jadwal1->harga]
        );

        Booking::firstOrCreate(
            ['kode_booking' => 'BK-20261125-002'],
            ['penumpang_id' => $sari->id, 'jadwal_id' => $jadwal2->id, 'harga' => $jadwal2->harga]
        );
    }
}
