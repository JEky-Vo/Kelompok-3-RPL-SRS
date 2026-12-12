@extends('layouts.app')

@section('judul', 'Booking dan Pendataan')

@section('isi')
@if (session('gagal'))
    <div class="alert alert-danger">{{ session('gagal') }}</div>
@endif

<form method="POST" action="/booking" novalidate>
    @csrf

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h6 class="mb-1">Data Penumpang</h6>
            <p class="text-muted small">Gunakan data sesuai identitas penumpang. Semua kolom wajib diisi.</p>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                           class="form-control @error('nama_lengkap') is-invalid @enderror"
                           placeholder="Masukkan nama lengkap">
                    @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" value="{{ old('nik') }}"
                           class="form-control @error('nik') is-invalid @enderror"
                           placeholder="16 digit angka">
                    @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon') }}"
                           class="form-control @error('no_telepon') is-invalid @enderror"
                           placeholder="08xxxxxxxxxx atau +62xxxxxxxxxx">
                    @error('no_telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label d-block">Jenis Kelamin</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="lk" value="Laki-laki"
                               {{ old('jenis_kelamin') === 'Laki-laki' ? 'checked' : '' }}>
                        <label class="form-check-label" for="lk">Laki-laki</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="pr" value="Perempuan"
                               {{ old('jenis_kelamin') === 'Perempuan' ? 'checked' : '' }}>
                        <label class="form-check-label" for="pr">Perempuan</label>
                    </div>
                    @error('jenis_kelamin') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Kota Alamat/Domisili</label>
                    <input type="text" name="kota_domisili" value="{{ old('kota_domisili') }}"
                           class="form-control @error('kota_domisili') is-invalid @enderror"
                           placeholder="Masukkan kota domisili">
                    @error('kota_domisili') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="mb-1">Pilih Jadwal</h6>
                    <p class="text-muted small">Pilih tepat satu jadwal untuk penumpang ini.</p>
                </div>
                <span class="badge text-bg-success">{{ $jadwal->count() }} jadwal tersedia</span>
            </div>

            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Pilih</th>
                        <th>PO/Bus</th>
                        <th>Kota Asal</th>
                        <th>Kota Tujuan</th>
                        <th>Tanggal</th>
                        <th>Jam Berangkat</th>
                        <th class="text-end">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwal as $j)
                        <tr>
                            <td>
                                <input class="form-check-input" type="radio" name="jadwal_id" value="{{ $j->id }}"
                                       {{ old('jadwal_id') == $j->id ? 'checked' : '' }}>
                            </td>
                            <td>{{ $j->nama_po }}</td>
                            <td>{{ $j->kota_asal }}</td>
                            <td>{{ $j->kota_tujuan }}</td>
                            <td>{{ \Carbon\Carbon::parse($j->tanggal)->format('d-m-Y') }}</td>
                            <td>{{ substr($j->jam_berangkat, 0, 5) }}</td>
                            <td class="text-end">Rp {{ number_format($j->harga, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada jadwal yang tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @error('jadwal_id') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="/booking" class="btn btn-outline-secondary">Reset Form</a>
        <button type="submit" class="btn btn-primary" @disabled($jadwal->isEmpty())>Simpan Booking</button>
    </div>
</form>
@endsection
