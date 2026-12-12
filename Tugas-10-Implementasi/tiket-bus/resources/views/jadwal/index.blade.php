@extends('layouts.app')

@section('judul', 'Jadwal Bus')

@section('isi')
@if (session('sukses'))
    <div class="alert alert-success">{{ session('sukses') }}</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">Kelola jadwal keberangkatan dan harga tiket bus.</p>
    <a href="/jadwal/tambah" class="btn btn-primary">+ Tambah Jadwal</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h6 class="mb-1">Daftar Jadwal</h6>
                <p class="text-muted small">Daftar jadwal bus yang tersedia untuk pemesanan tiket.</p>
            </div>
            <span class="badge text-bg-primary">{{ $jadwal->count() }} jadwal</span>
        </div>

        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>PO/Bus</th>
                    <th>Kota Asal</th>
                    <th>Kota Tujuan</th>
                    <th>Tanggal</th>
                    <th>Jam Berangkat</th>
                    <th class="text-end">Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jadwal as $j)
                    <tr>
                        <td>{{ $j->nama_po }}</td>
                        <td>{{ $j->kota_asal }}</td>
                        <td>{{ $j->kota_tujuan }}</td>
                        <td>{{ \Carbon\Carbon::parse($j->tanggal)->format('d-m-Y') }}</td>
                        <td>{{ substr($j->jam_berangkat, 0, 5) }}</td>
                        <td class="text-end">Rp {{ number_format($j->harga, 0, ',', '.') }}</td>
                        <td><a href="/jadwal/{{ $j->id }}/ubah" class="btn btn-sm btn-outline-primary">Ubah</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada jadwal.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="text-muted small mt-2">Menampilkan {{ $jadwal->count() }} jadwal</div>
    </div>
</div>
@endsection
