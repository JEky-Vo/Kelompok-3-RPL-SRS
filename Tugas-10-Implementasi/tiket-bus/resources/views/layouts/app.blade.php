<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Pemesanan Tiket Bus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #F3F4F6; }
        .sidebar { width: 240px; min-height: 100vh; background: #1E2A5E; }
        .sidebar .nav-link { color: #fff; border-radius: 8px; }
        .sidebar .nav-link:hover { background: rgba(255, 255, 255, 0.12); }
        .sidebar .nav-link.menu-aktif { background: #1D4ED8; }
        .btn-primary {
            --bs-btn-bg: #1D4ED8; --bs-btn-border-color: #1D4ED8;
            --bs-btn-hover-bg: #1E40AF; --bs-btn-hover-border-color: #1E40AF;
        }
        .card { border: 0; border-radius: 12px; }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar text-white p-3 d-flex flex-column">
        <div class="fw-bold mb-4">Sistem Informasi Pemesanan Tiket Bus</div>
        <nav class="nav flex-column gap-1">
            <a class="nav-link {{ request()->is('booking*') ? 'menu-aktif' : '' }}" href="/booking">Booking dan Pendataan</a>
            <a class="nav-link {{ request()->is('jadwal*') ? 'menu-aktif' : '' }}" href="/jadwal">Jadwal Bus</a>
            <a class="nav-link {{ request()->is('riwayat*') ? 'menu-aktif' : '' }}" href="/riwayat">Riwayat</a>
        </nav>
        <div class="mt-auto">
            <div class="small mb-2">
                {{ auth()->user()->nama_lengkap }}<br>
                <span class="opacity-75">Petugas loket</span>
            </div>
            <button type="button" class="btn btn-outline-light w-100"
                    data-bs-toggle="modal" data-bs-target="#modalLogout">Logout</button>
        </div>
    </aside>

    <main class="flex-grow-1 p-4">
        <h4 class="mb-3">@yield('judul')</h4>
        @yield('isi')
    </main>
</div>

<!-- Konfirmasi logout -->
<div class="modal fade" id="modalLogout" tabindex="-1" aria-labelledby="judulModalLogout" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="judulModalLogout">Konfirmasi Logout</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin keluar dari aplikasi?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" action="/logout" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-primary">Ya, Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
