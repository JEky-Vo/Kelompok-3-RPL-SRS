# Sistem Informasi Pemesanan Tiket Bus pada Loket Terminal Berbasis Web

Tugas Mata Kuliah Rekayasa Perangkat Lunak, Kelompok [nomor]

Anggota:
1. Muhamad Yahya Ramadhan (202343501535)
2. Dzaki Dzain Budiarto (202343501559)
3. Rizky Septian (202343501579)

## Teknologi
- PHP 8.3 atau lebih baru
- Laravel 13
- MySQL 8.4
- Bootstrap 5.3 (dimuat lewat internet/CDN)

## Status Implementasi
- Selesai: struktur database (tabel jadwal, penumpang, booking, users), model, data contoh, halaman daftar Jadwal Bus.
- Dalam pengerjaan: login dan logout, booking, riwayat, tambah dan ubah jadwal.

## Cara Menjalankan
1. Pasang PHP 8.3 atau lebih baru, Composer, dan MySQL 8.4.
2. Masuk ke folder proyek, lalu pasang pustaka:

   ```
   composer install
   ```

3. Salin file pengaturan dan buat kunci aplikasi:

   ```
   cp .env.example .env
   php artisan key:generate
   ```

4. Buat database dan akun di MySQL (masuk dengan `sudo mysql`):

   ```sql
   CREATE DATABASE tiket_bus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'tiket_user'@'localhost' IDENTIFIED BY 'ISI_KATA_SANDI';
   GRANT ALL PRIVILEGES ON tiket_bus.* TO 'tiket_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

5. Isi `DB_PASSWORD` di file `.env` dengan kata sandi yang sama.
6. Buat tabel beserta data contoh:

   ```
   php artisan migrate --seed
   ```

   Alternatif: impor file database yang sudah diekspor (jangan dijalankan bersama langkah di atas):

   ```
   mysql -u tiket_user -p tiket_bus < database/export/tiket_bus.sql
   ```

7. Jalankan aplikasi, lalu buka http://127.0.0.1:8000

   ```
   php artisan serve
   ```

## Akun Demo
- Username: `petugas1`
- Kata sandi: `petugas123`

Akun ini hanya untuk demo. Fitur login belum aktif pada versi ini.


## Aplikasi Online (Demo)

Alamat: https://kelompok-3-rpl-srs-production.up.railway.app

- Login dengan username `petugas1`. Kata sandi demo online diberikan terpisah kepada dosen, tidak ditulis di sini. Akun `petugas1` dengan kata sandi `petugas123` di bagian atas hanya berlaku untuk pemasangan di komputer lokal.
- Semua data di situs ini fiktif. Jangan memasukkan data penumpang yang sebenarnya.
- Situs dipasang di Railway dengan MySQL dan berjalan dalam masa percobaan, sehingga layanan dapat berhenti sewaktu-waktu. Kode dan berkas database tetap tersedia di repositori ini.
- Pembukaan pertama setelah layanan lama tidak dipakai bisa memakan waktu beberapa detik.
