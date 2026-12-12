@extends('layouts.app')

@section('judul', 'Edit Booking')

@section('isi')
@if (session('gagal'))
    <div class="alert alert-danger">{{ session('gagal') }}</div>
@endif

<p class="text-muted">Perbarui data penumpang atau pilih jadwal keberangkatan yang berbeda.</p>

<form method="POST" action="/riwayat/{{ $booking->kode_booking }}" novalidate>
    @csrf
    @method('PUT')

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h6 class="mb-1">Data Penumpang</h6>
            <p class="text-muted small">Gunakan data sesuai identitas penumpang. Semua kolom wajib diisi.</p>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Kode Booking</label>
                    <input type="text" class="form-control" value="{{ $booking->kode_booking }}" disabled>
                    <div class="form-text">Kode booking tidak dapat diubah.</div>
                </div>
                <div class="col-md-6"></div>

                <div class="col-md-4">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap"
                           value="{{ old('nama_lengkap', $booking->penumpang->nama_lengkap) }}"
                           class="form-control @error('nama_lengkap') is-invalid @enderror">
                    @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" value="{{ old('nik', $booking->penumpang->nik) }}"
                           class="form-control @error('nik') is-invalid @enderror">
                    @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon', $booking->penumpang->no_telepon) }}"
                           class="form-control @error('no_telepon') is-invalid @enderror">
                    @error('no_telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label d-block">Jenis Kelamin</label>
                    @php $jk = old('jenis_kelamin', $booking->penumpang->jenis_kelamin); @endphp
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="lk" value="Laki-laki"
                               {{ $jk === 'Laki-laki' ? 'checked' : '' }}>
                        <label class="form-check-label" for="lk">Laki-laki</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="pr" value="Perempuan"
                               {{ $jk === 'Perempuan' ? 'checked' : '' }}>
                        <label class="form-check-label" for="pr">Perempuan</label>
                    </div>
                    @error('jenis_kelamin') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Kota Alamat/Domisili</label>
                    <input type="text" name="kota_domisili"
                           value="{{ old('kota_domisili', $booking->penumpang->kota_domisili) }}"
                           class="form-control @error('kota_domisili') is-invalid @enderror">
                    @error('kota_domisili') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="mb-1">Pilih Jadwal</h6>
                    <p class="text-muted small">Pilih satu jadwal untuk penumpang ini.</p>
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
                    @foreach ($jadwal as $j)
                        <tr>
                            <td>
                                <input class="form-check-input" type="radio" name="jadwal_id" value="{{ $j->id }}"
                                       {{ (int) old('jadwal_id', $booking->jadwal_id) === (int) $j->id ? 'checked' : '' }}>
                            </td>
                            <td>
                                {{ $j->nama_po }}
                                @if ((int) $j->id === (int) $booking->jadwal_id)
                                    <span class="badge text-bg-secondary">Jadwal saat ini</span>
                                @endif
                            </td>
                            <td>{{ $j->kota_asal }}</td>
                            <td>{{ $j->kota_tujuan }}</td>
                            <td>{{ \Carbon\Carbon::parse($j->tanggal)->format('d-m-Y') }}</td>
                            <td>{{ substr($j->jam_berangkat, 0, 5) }}</td>
                            <td class="text-end">Rp {{ number_format($j->harga, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @error('jadwal_id') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
            <p class="text-muted small mt-3 mb-0">Jika jadwal diganti, harga mengikuti harga jadwal baru.</p>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="/riwayat/{{ $booking->kode_booking }}" class="btn btn-outline-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>
@endsection
