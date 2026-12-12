@extends('layouts.app')

@section('judul', 'Form Jadwal')

@section('isi')
<div class="mb-3">
    <h5 class="mb-0">{{ $mode === 'tambah' ? 'Tambah Jadwal' : 'Ubah Jadwal' }}</h5>
    <p class="text-muted small">
        {{ $mode === 'tambah'
            ? 'Lengkapi informasi berikut untuk menambahkan jadwal bus baru.'
            : 'Perbarui informasi jadwal keberangkatan bus.' }}
    </p>
</div>

<form method="POST" action="{{ $mode === 'tambah' ? '/jadwal' : '/jadwal/' . $jadwal->id }}" novalidate>
    @csrf
    @if ($mode === 'ubah')
        @method('PUT')
    @endif

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h6 class="mb-1">Informasi Jadwal</h6>
            <p class="text-muted small">Pastikan rute, waktu keberangkatan, dan harga tiket sudah sesuai. Semua kolom wajib diisi.</p>

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">PO/Bus</label>
                    <input type="text" name="nama_po" value="{{ old('nama_po', $jadwal->nama_po) }}"
                           class="form-control @error('nama_po') is-invalid @enderror"
                           placeholder="Masukkan nama PO/bus">
                    @error('nama_po') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kota Asal</label>
                    <input type="text" name="kota_asal" value="{{ old('kota_asal', $jadwal->kota_asal) }}"
                           class="form-control @error('kota_asal') is-invalid @enderror"
                           placeholder="Masukkan kota asal">
                    @error('kota_asal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kota Tujuan</label>
                    <input type="text" name="kota_tujuan" value="{{ old('kota_tujuan', $jadwal->kota_tujuan) }}"
                           class="form-control @error('kota_tujuan') is-invalid @enderror"
                           placeholder="Masukkan kota tujuan">
                    @error('kota_tujuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', $jadwal->tanggal) }}"
                           class="form-control @error('tanggal') is-invalid @enderror">
                    @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Jam Keberangkatan</label>
                    <input type="time" name="jam_berangkat"
                           value="{{ old('jam_berangkat', $jadwal->jam_berangkat ? substr($jadwal->jam_berangkat, 0, 5) : '') }}"
                           class="form-control @error('jam_berangkat') is-invalid @enderror">
                    @error('jam_berangkat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Harga Tiket</label>
                    <div class="input-group has-validation">
                        <span class="input-group-text">Rp</span>
                        <input type="text" name="harga" value="{{ old('harga', $jadwal->harga) }}"
                               class="form-control @error('harga') is-invalid @enderror"
                               placeholder="0">
                        @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-text">Masukkan nominal dalam angka.</div>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-end gap-2">
                <a href="/jadwal" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>

    <p class="text-muted small">
        {{ $mode === 'tambah'
            ? 'Jadwal yang disimpan akan tersedia pada halaman booking tiket.'
            : 'Perubahan jadwal akan digunakan pada pemesanan tiket berikutnya. Booking yang sudah tersimpan tetap memakai harga lamanya.' }}
    </p>
</form>
@endsection
