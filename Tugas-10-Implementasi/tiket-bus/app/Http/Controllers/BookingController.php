<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\Penumpang;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // FR-3: hanya jadwal yang tanggal dan jam keberangkatannya belum lewat
    private function jadwalTersedia()
    {
        return Jadwal::whereRaw('TIMESTAMP(tanggal, jam_berangkat) > ?', [now()->toDateTimeString()])
            ->orderBy('tanggal')
            ->orderBy('jam_berangkat')
            ->get();
    }

    public function create()
    {
        return view('booking.create', ['jadwal' => $this->jadwalTersedia()]);
    }

    public function store(Request $request)
    {
        // FR-2: validasi data penumpang
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'nik' => ['required', 'digits:16'],
            'no_telepon' => ['required', 'regex:/^(08\d{8,11}|\+62\d{8,11})$/'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'kota_domisili' => ['required', 'string', 'max:50'],
            'jadwal_id' => ['required', 'exists:jadwal,id'],
        ], [
            'required' => ':attribute wajib diisi.',
            'nik.digits' => 'NIK harus 16 digit angka.',
            'no_telepon.regex' => 'Format nomor telepon tidak valid (10-13 digit, diawali 08 atau +62).',
            'jenis_kelamin.in' => 'Pilih jenis kelamin.',
            'jadwal_id.required' => 'Pilih satu jadwal keberangkatan.',
            'jadwal_id.exists' => 'Jadwal yang dipilih tidak ditemukan.',
        ], [
            'nama_lengkap' => 'Nama lengkap',
            'nik' => 'NIK',
            'no_telepon' => 'Nomor telepon',
            'jenis_kelamin' => 'Jenis kelamin',
            'kota_domisili' => 'Kota alamat/domisili',
        ]);

        $jadwal = Jadwal::findOrFail($data['jadwal_id']);

        // jadwal yang sudah lewat tidak boleh dipesan
        if (Carbon::parse($jadwal->tanggal . ' ' . $jadwal->jam_berangkat)->isPast()) {
            return back()->withInput()->withErrors(['jadwal_id' => 'Jadwal yang dipilih sudah lewat.']);
        }

        // NFR-4: tidak ada dua booking untuk NIK dan jadwal yang sama
        $sudahAda = Booking::where('jadwal_id', $jadwal->id)
            ->whereHas('penumpang', fn ($q) => $q->where('nik', $data['nik']))
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'nik' => 'NIK ini sudah memiliki booking pada jadwal yang dipilih.',
            ]);
        }

        // NFR-5: penumpang dan booking disimpan dalam satu transaksi
        try {
            $booking = DB::transaction(function () use ($data, $jadwal) {
                $penumpang = Penumpang::create([
                    'nama_lengkap' => $data['nama_lengkap'],
                    'nik' => $data['nik'],
                    'no_telepon' => $data['no_telepon'],
                    'jenis_kelamin' => $data['jenis_kelamin'],
                    'kota_domisili' => $data['kota_domisili'],
                ]);

                return Booking::create([
                    'kode_booking' => $this->buatKode(),
                    'penumpang_id' => $penumpang->id,
                    'jadwal_id' => $jadwal->id,
                    'harga' => $jadwal->harga, // BR-3: harga saat booking dibuat
                ]);
            });
        } catch (\Throwable $e) {
            // FR-7 dan NFR-6: notifikasi gagal, isian form tetap
            return back()->withInput()->with('gagal', 'Booking gagal disimpan. Silakan coba lagi.');
        }

        return redirect('/booking/berhasil/' . $booking->kode_booking);
    }

    // FR-6: kode booking unik, contoh BK-20261206-001
    private function buatKode(): string
    {
        $tanggal = now()->format('Ymd');
        $urut = Booking::where('kode_booking', 'like', "BK-{$tanggal}-%")->count() + 1;

        return sprintf('BK-%s-%03d', $tanggal, $urut);
    }

    public function berhasil($kode)
    {
        $booking = Booking::with(['penumpang', 'jadwal'])->where('kode_booking', $kode)->firstOrFail();

        return view('booking.berhasil', compact('booking'));
    }

    public function tiket($kode)
    {
        $booking = Booking::with(['penumpang', 'jadwal'])->where('kode_booking', $kode)->firstOrFail();

        return view('booking.tiket', compact('booking'));
    }
}
