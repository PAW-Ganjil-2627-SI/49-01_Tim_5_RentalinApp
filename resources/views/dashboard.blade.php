<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Informasi Rental Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white">
    <div class="container py-5">
        <h2 class="text-center fw-normal mb-4">Sistem Informasi Rental Mobil</h2>

        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card border shadow-sm">
                    <div class="card-header bg-dark text-white py-2 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-semibold">Dashboard Utama</h6>
                        <div class="d-flex align-items-center gap-3">
                            <span class="small">{{ Auth::user()?->name ?? 'Pengguna' }}</span>
                            <form action="{{ route('logout') }}" method="POST" class="mb-0">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success py-2">{{ session('success') }}</div>
                        @endif

                        <p class="mb-1">Selamat datang, <strong>{{ Auth::user()?->name ?? 'Pengguna' }}</strong>!</p>
                        <p class="text-muted small mb-4">Email terdaftar: {{ Auth::user()?->email ?? '-' }}</p>

                        <div class="row g-3">
                            <!-- 1. Modul Armada Kendaraan -->
                            <div class="col-md-4">
                                <div class="card border h-100">
                                    <div class="card-header bg-primary text-white py-2">
                                        <h6 class="mb-0 fw-semibold">Modul Armada Kendaraan</h6>
                                    </div>
                                    <div class="card-body d-flex flex-column justify-content-between">
                                        <p class="small text-muted mb-3">
                                            Pengelolaan master unit kendaraan, nomor plat, merk, tahun pembuatan, dan tipe transmisi.
                                        </p>
                                        <a href="{{ Route::has('armada.index') ? route('armada.index') : '#' }}" class="btn btn-primary btn-sm w-100">Buka Modul</a>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Modul Paket Rental -->
                            <div class="col-md-4">
                                <div class="card border h-100">
                                    <div class="card-header bg-primary text-white py-2">
                                        <h6 class="mb-0 fw-semibold">Modul Paket Rental</h6>
                                    </div>
                                    <div class="card-body d-flex flex-column justify-content-between">
                                        <p class="small text-muted mb-3">
                                            Pengelolaan jenis paket sewa (Lepas Kunci, All-in, Luar Kota), durasi sewa, dan ketentuan.
                                        </p>
                                        <a href="{{ Route::has('paket.index') ? route('paket.index') : '#' }}" class="btn btn-primary btn-sm w-100">Buka Modul</a>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. Modul Driver / Pengemudi -->
                            <div class="col-md-4">
                                <div class="card border h-100">
                                    <div class="card-header bg-primary text-white py-2">
                                        <h6 class="mb-0 fw-semibold">Modul Driver / Pengemudi</h6>
                                    </div>
                                    <div class="card-body d-flex flex-column justify-content-between">
                                        <p class="small text-muted mb-3">
                                            Pengelolaan profil driver profesional, nomor SIM aktif, status keaktifan, dan kontak.
                                        </p>
                                        <a href="{{ Route::has('driver.index') ? route('driver.index') : '#' }}" class="btn btn-primary btn-sm w-100">Buka Modul</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>