<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RiwayatController extends Controller
{
    // FR-13 dan FR-14: daftar riwayat dengan pencarian
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $booking = Booking::with(['penumpang', 'jadwal'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($cari) use ($q) {
                    $cari->where('kode_booking', 'like', "%{$q}%")
                        ->orWhereHas('penumpang', function ($p) use ($q) {
                            $p->where('nama_lengkap', 'like', "%{$q}%")
                                ->orWhere('nik', 'like', "%{$q}%");
                        });
                });
            })
            ->latest('id')
            ->get();

        return view('riwayat.index', compact('booking', 'q'));
    }

    // FR-15: detail booking
    public function show($kode)
    {
        $booking = $this->cariBooking($kode);

        return view('riwayat.show', compact('booking'));
    }

    // FR-16: form edit (kode booking terkunci)
    public function edit($kode)
    {
        $booking = $this->cariBooking($kode);

        // jadwal yang belum lewat, ditambah jadwal booking saat ini agar tetap bisa dipilih
        $jadwal = Jadwal::whereRaw('TIMESTAMP(tanggal, jam_berangkat) > ?', [now()->toDateTimeString()])
            ->orWhere('id', $booking->jadwal_id)
            ->orderBy('tanggal')
            ->orderBy('jam_berangkat')
            ->get();

        return view('riwayat.edit', compact('booking', 'jadwal'));
    }

    public function update(Request $request, $kode)
    {
        $booking = $this->cariBooking($kode);

        // FR-2 berlaku juga saat edit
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

        $jadwalBaru = Jadwal::findOrFail($data['jadwal_id']);
        $jadwalBerubah = (int) $jadwalBaru->id !== (int) $booking->jadwal_id;

        // jadwal yang sudah lewat tidak boleh dipilih sebagai jadwal baru
        if ($jadwalBerubah
            && Carbon::parse($jadwalBaru->tanggal . ' ' . $jadwalBaru->jam_berangkat)->isPast()) {
            return back()->withInput()->withErrors(['jadwal_id' => 'Jadwal yang dipilih sudah lewat.']);
        }

        // NFR-4: tidak ada dua booking untuk NIK dan jadwal yang sama (booking ini dikecualikan)
        $sudahAda = Booking::where('jadwal_id', $jadwalBaru->id)
            ->where('id', '!=', $booking->id)
            ->whereHas('penumpang', fn ($q) => $q->where('nik', $data['nik']))
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'nik' => 'NIK ini sudah memiliki booking pada jadwal yang dipilih.',
            ]);
        }

        // NFR-5: perubahan disimpan dalam satu transaksi
        try {
            DB::transaction(function () use ($booking, $data, $jadwalBaru, $jadwalBerubah) {
                $booking->penumpang->update([
                    'nama_lengkap' => $data['nama_lengkap'],
                    'nik' => $data['nik'],
                    'no_telepon' => $data['no_telepon'],
                    'jenis_kelamin' => $data['jenis_kelamin'],
                    'kota_domisili' => $data['kota_domisili'],
                ]);

                $booking->update([
                    'jadwal_id' => $jadwalBaru->id,
                    // jadwal diganti: harga mengikuti jadwal baru; jika tidak, harga lama tetap (BR-3)
                    'harga' => $jadwalBerubah ? $jadwalBaru->harga : $booking->harga,
                ]);
            });
        } catch (\Throwable $e) {
            return back()->withInput()->with('gagal', 'Perubahan gagal disimpan. Silakan coba lagi.');
        }

        return redirect('/riwayat/' . $booking->kode_booking)->with('sukses', 'Perubahan berhasil disimpan');
    }

    private function cariBooking($kode): Booking
    {
        return Booking::with(['penumpang', 'jadwal'])
            ->where('kode_booking', $kode)
            ->firstOrFail();
    }
}
