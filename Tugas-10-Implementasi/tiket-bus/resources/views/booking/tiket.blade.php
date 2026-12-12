<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tiket {{ $booking->kode_booking }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .tiket { max-width: 480px; margin: 24px auto; border: 1px solid #ddd; padding: 24px; }
        .garis { border-bottom: 3px solid #1D4ED8; margin-bottom: 16px; }
        @media print { .tanpa-cetak { display: none; } .tiket { border: 0; } }
    </style>
</head>
<body>
<div class="tiket">
    <h3 class="fw-bold mb-0">TIKET BUS</h3>
    <div class="text-muted small garis pb-2">Sistem Informasi Pemesanan Tiket Bus Loket Terminal</div>

    <div class="text-muted small">Kode booking</div>
    <div class="fs-5 fw-bold text-primary mb-3">{{ $booking->kode_booking }}</div>

    <div class="text-muted small">Nama penumpang</div>
    <div class="fw-semibold mb-3">{{ $booking->penumpang->nama_lengkap }}</div>

    <div class="text-muted small">Rute (kota asal - kota tujuan)</div>
    <div class="fw-semibold mb-3">{{ $booking->jadwal->kota_asal }} - {{ $booking->jadwal->kota_tujuan }}</div>

    <div class="row mb-3">
        <div class="col-6">
            <div class="text-muted small">Tanggal</div>
            <div class="fw-semibold">{{ \Carbon\Carbon::parse($booking->jadwal->tanggal)->format('d-m-Y') }}</div>
        </div>
        <div class="col-6">
            <div class="text-muted small">Jam keberangkatan</div>
            <div class="fw-semibold">{{ substr($booking->jadwal->jam_berangkat, 0, 5) }} WIB</div>
        </div>
    </div>

    <div class="text-muted small">PO/Bus</div>
    <div class="fw-semibold mb-3">{{ $booking->jadwal->nama_po }}</div>

    <div class="d-flex justify-content-between border-top pt-3">
        <span class="text-muted">Harga</span>
        <span class="fs-5 fw-bold">Rp {{ number_format($booking->harga, 0, ',', '.') }}</span>
    </div>

    <div class="text-center text-muted small mt-3">Harap hadir 30 menit sebelum keberangkatan.</div>
</div>

<div class="text-center tanpa-cetak mb-4">
    <button class="btn btn-primary" onclick="window.print()">Cetak</button>
</div>
</body>
</html>
