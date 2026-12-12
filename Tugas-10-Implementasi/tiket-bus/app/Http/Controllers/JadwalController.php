<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    // FR-9: daftar jadwal
    public function index()
    {
        $jadwal = Jadwal::orderBy('tanggal')->orderBy('jam_berangkat')->get();

        return view('jadwal.index', compact('jadwal'));
    }

    // FR-10: form tambah
    public function create()
    {
        return view('jadwal.form', ['jadwal' => new Jadwal(), 'mode' => 'tambah']);
    }

    public function store(Request $request)
    {
        Jadwal::create($this->validasi($request));

        return redirect('/jadwal')->with('sukses', 'Jadwal berhasil disimpan');
    }

    // FR-11: form ubah
    public function edit(Jadwal $jadwal)
    {
        return view('jadwal.form', ['jadwal' => $jadwal, 'mode' => 'ubah']);
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $jadwal->update($this->validasi($request));

        return redirect('/jadwal')->with('sukses', 'Jadwal berhasil disimpan');
    }

    // NFR-9: semua masukan divalidasi sebelum disimpan
    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_po' => ['required', 'string', 'max:100'],
            'kota_asal' => ['required', 'string', 'max:50'],
            'kota_tujuan' => ['required', 'string', 'max:50', 'different:kota_asal'],
            'tanggal' => ['required', 'date'],
            'jam_berangkat' => ['required', 'date_format:H:i'],
            'harga' => ['required', 'integer', 'min:1', 'max:99999999'],
        ], [
            'required' => ':attribute wajib diisi.',
            'different' => 'Kota tujuan harus berbeda dari kota asal.',
            'date' => 'Tanggal tidak valid.',
            'date_format' => 'Jam harus berformat jam:menit, contoh 08:00.',
            'integer' => 'Harga harus berupa angka.',
            'min' => 'Harga harus lebih dari 0.',
        ], [
            'nama_po' => 'PO/Bus',
            'kota_asal' => 'Kota asal',
            'kota_tujuan' => 'Kota tujuan',
            'tanggal' => 'Tanggal',
            'jam_berangkat' => 'Jam keberangkatan',
            'harga' => 'Harga tiket',
        ]);
    }
}
