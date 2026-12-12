<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\Penumpang;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun petugas. Kata sandi di-hash otomatis oleh model User (NFR-10).
        User::create([
            'nama_lengkap' => 'Budi Santoso',
            'username' => 'petugas1',
            'password' => 'petugas123',
        ]);

        // Lima jadwal contoh (data fiktif)
        $jadwal1 = Jadwal::create([
            'nama_po' => 'PO Maju Contoh',
            'kota_asal' => 'Jakarta',
            'kota_tujuan' => 'Bandung',
            'tanggal' => now()->addDays(7)->toDateString(),
            'jam_berangkat' => '08:00',
            'harga' => 120000,
        ]);

        $jadwal2 = Jadwal::create([
            'nama_po' => 'PO Contoh Trans',
            'kota_asal' => 'Jakarta',
            'kota_tujuan' => 'Cirebon',
            'tanggal' => now()->addDays(8)->toDateString(),
            'jam_berangkat' => '09:30',
            'harga' => 95000,
        ]);

        Jadwal::create([
            'nama_po' => 'PO Sinar Contoh',
            'kota_asal' => 'Jakarta',
            'kota_tujuan' => 'Semarang',
            'tanggal' => now()->addDays(9)->toDateString(),
            'jam_berangkat' => '19:00',
            'harga' => 250000,
        ]);

        Jadwal::create([
            'nama_po' => 'PO Maju Contoh',
            'kota_asal' => 'Bandung',
            'kota_tujuan' => 'Yogyakarta',
            'tanggal' => now()->addDays(10)->toDateString(),
            'jam_berangkat' => '20:30',
            'harga' => 220000,
        ]);

        Jadwal::create([
            'nama_po' => 'PO Contoh Trans',
            'kota_asal' => 'Cirebon',
            'kota_tujuan' => 'Surabaya',
            'tanggal' => now()->addDays(10)->toDateString(),
            'jam_berangkat' => '18:00',
            'harga' => 230000,
        ]);

        // Dua penumpang dan dua booking (sama dengan object diagram)
        $andi = Penumpang::create([
            'nama_lengkap' => 'Andi Pratama',
            'nik' => '3200000000000001',
            'no_telepon' => '081200000001',
            'jenis_kelamin' => 'Laki-laki',
            'kota_domisili' => 'Bogor',
        ]);

        $sari = Penumpang::create([
            'nama_lengkap' => 'Sari Lestari',
            'nik' => '3200000000000002',
            'no_telepon' => '081200000002',
            'jenis_kelamin' => 'Perempuan',
            'kota_domisili' => 'Depok',
        ]);

        // Harga booking disalin dari jadwal saat booking dibuat (BR-3)
        Booking::create([
            'kode_booking' => 'BK-20261125-001',
            'penumpang_id' => $andi->id,
            'jadwal_id' => $jadwal1->id,
            'harga' => $jadwal1->harga,
        ]);

        Booking::create([
            'kode_booking' => 'BK-20261125-002',
            'penumpang_id' => $sari->id,
            'jadwal_id' => $jadwal2->id,
            'harga' => $jadwal2->harga,
        ]);
    }
}
