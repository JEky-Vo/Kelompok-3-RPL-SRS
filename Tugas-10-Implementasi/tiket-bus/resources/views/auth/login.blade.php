<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Pemesanan Tiket Bus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #F3F4F6; }
        .btn-primary {
            --bs-btn-bg: #1D4ED8; --bs-btn-border-color: #1D4ED8;
            --bs-btn-hover-bg: #1E40AF; --bs-btn-hover-border-color: #1E40AF;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <div class="d-flex justify-content-between px-4 py-3 small text-muted">
        <span>Portal petugas loket</span>
        <span>Akses khusus petugas</span>
    </div>

    <div class="flex-grow-1 d-flex align-items-center justify-content-center">
        <div class="card shadow-sm" style="width: 380px; border: 0; border-radius: 12px;">
            <div class="card-body p-4">
                <h5 class="text-center fw-bold">Sistem Informasi Pemesanan Tiket Bus pada Loket Terminal</h5>
                <p class="text-center text-muted small mb-4">Masuk untuk mengakses layanan loket.</p>

                @if (session('gagal_login'))
                    <div class="alert alert-danger py-2 small">{{ session('gagal_login') }}</div>
                @endif

                <form method="POST" action="/login" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" autofocus
                               class="form-control @error('username') is-invalid @enderror"
                               placeholder="Masukkan username">
                        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kata Sandi</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Masukkan kata sandi">
                            <button type="button" class="btn btn-outline-secondary"
                                    onclick="var p=document.getElementById('password'); p.type = p.type==='password' ? 'text' : 'password';">
                                Lihat
                            </button>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>

                <p class="text-center text-muted small mt-4 mb-0">Kendala akses? Hubungi administrator terminal.</p>
            </div>
        </div>
    </div>
</body>
</html>
