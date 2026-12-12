@extends('layouts.app')

@section('judul', 'Riwayat')

@section('isi')
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h6 class="mb-2">Cari booking</h6>
        <form method="GET" action="/riwayat" class="d-flex gap-2">
            <input type="text" name="q" value="{{ $q }}" class="form-control"
                   placeholder="Cari nama penumpang, NIK, atau kode booking">
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h6 class="mb-1">Daftar Booking</h6>
                <p class="text-muted small">NIK disamarkan untuk melindungi data penumpang.</p>
            </div>
            <span class="badge text-bg-primary">{{ $booking->count() }} booking</span>
        </div>

        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Nama Penumpang</th>
                    <th>NIK</th>
                    <th>Rute</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th class="text-end">Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($booking as $b)
                    <tr>
                        <td>{{ $b->kode_booking }}</td>
                        <td>{{ $b->penumpang->nama_lengkap }}</td>
                        <td>{{ $b->penumpang->nikTersamar() }}</td>
                        <td>{{ $b->jadwal->kota_asal }} - {{ $b->jadwal->kota_tujuan }}</td>
                        <td>{{ \Carbon\Carbon::parse($b->jadwal->tanggal)->format('d-m-Y') }}</td>
                        <td>{{ substr($b->jadwal->jam_berangkat, 0, 5) }}</td>
                        <td class="text-end">Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                        <td><a href="/riwayat/{{ $b->kode_booking }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            @if ($q !== '')
                                <div class="fw-semibold">Data tidak ditemukan</div>
                                <div class="text-muted small">Coba gunakan nama, NIK, atau kode booking lainnya.</div>
                            @else
                                <div class="text-muted">Belum ada booking.</div>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="text-muted small mt-2">Menampilkan {{ $booking->count() }} booking</div>
    </div>
</div>
@endsection
