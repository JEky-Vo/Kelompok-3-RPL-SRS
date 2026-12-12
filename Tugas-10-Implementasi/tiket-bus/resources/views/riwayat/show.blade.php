@extends('layouts.app')

@section('judul', 'Detail Booking')

@section('isi')
@if (session('sukses'))
    <div class="alert alert-success">{{ session('sukses') }}</div>
@endif
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">Lihat data lengkap penumpang dan jadwal perjalanan.</p>
    <a href="/riwayat">Kembali</a>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="text-muted small">Kode Booking</div>
        <h4 class="text-primary mb-3">{{ $booking->kode_booking }}</h4>
        <hr>

        <h6 class="mb-3">Data Penumpang</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="text-muted small">Nama Lengkap</div>
                <div class="fw-semibold">{{ $booking->penumpang->nama_lengkap }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">NIK</div>
                <div class="fw-semibold">{{ $booking->penumpang->nik }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Nomor Telepon</div>
                <div class="fw-semibold">{{ $booking->penumpang->no_telepon }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Jenis Kelamin</div>
                <div class="fw-semibold">{{ $booking->penumpang->jenis_kelamin }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Kota Domisili</div>
                <div class="fw-semibold">{{ $booking->penumpang->kota_domisili }}</div>
            </div>
        </div>

        <h6 class="mb-3">Jadwal Perjalanan</h6>
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="text-muted small">Rute</div>
                <div class="fw-semibold">{{ $booking->jadwal->kota_asal }} - {{ $booking->jadwal->kota_tujuan }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Tanggal</div>
                <div class="fw-semibold">{{ \Carbon\Carbon::parse($booking->jadwal->tanggal)->format('d-m-Y') }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Jam</div>
                <div class="fw-semibold">{{ substr($booking->jadwal->jam_berangkat, 0, 5) }} WIB</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">PO/Bus</div>
                <div class="fw-semibold">{{ $booking->jadwal->nama_po }}</div>
            </div>
        </div>

        <div class="d-flex justify-content-between bg-light rounded p-3">
            <span class="text-muted">Harga</span>
            <span class="fw-bold text-primary">Rp {{ number_format($booking->harga, 0, ',', '.') }}</span>
        </div>
    </div>
</div>

<a href="/riwayat/{{ $booking->kode_booking }}/edit" class="btn btn-primary">Edit</a>
<a href="/tiket/{{ $booking->kode_booking }}" target="_blank" class="btn btn-outline-secondary">Cetak Ulang Tiket</a>
@endsection
