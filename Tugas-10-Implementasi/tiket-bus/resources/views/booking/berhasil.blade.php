@extends('layouts.app')

@section('judul', 'Booking Berhasil')

@section('isi')
<div class="alert alert-success">Booking berhasil disimpan.</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <h4 class="text-primary mb-1">Kode Booking: {{ $booking->kode_booking }}</h4>
        <p class="text-muted small mb-3">Simpan kode booking ini sebagai referensi pemesanan.</p>
        <hr>
        <h6 class="mb-3">Ringkasan perjalanan</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="text-muted small">Nama penumpang</div>
                <div class="fw-semibold">{{ $booking->penumpang->nama_lengkap }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Rute</div>
                <div class="fw-semibold">{{ $booking->jadwal->kota_asal }} - {{ $booking->jadwal->kota_tujuan }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Tanggal</div>
                <div class="fw-semibold">{{ \Carbon\Carbon::parse($booking->jadwal->tanggal)->format('d-m-Y') }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Jam keberangkatan</div>
                <div class="fw-semibold">{{ substr($booking->jadwal->jam_berangkat, 0, 5) }} WIB</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">PO/Bus</div>
                <div class="fw-semibold">{{ $booking->jadwal->nama_po }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Harga</div>
                <div class="fw-semibold text-primary">Rp {{ number_format($booking->harga, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<a href="/tiket/{{ $booking->kode_booking }}" target="_blank" class="btn btn-primary">Cetak Tiket</a>
<a href="/booking" class="btn btn-outline-secondary">Booking Baru</a>
@endsection
