<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Informasi Rental Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h2 class="text-center fw-semibold mb-4">Sistem Informasi Rental Mobil</h2>

        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h6 class="mb-0 fw-semibold">Dashboard Utama</h6>
                        <div class="d-flex align-items-center gap-3">
                            <span class="small">{{ Auth::user()?->name ?? 'Pengguna' }}</span>
                            <form action="{{ route('logout') }}" method="POST" class="mb-0 d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        @if(session('success'))
                            <div class="alert alert-success py-2">{{ session('success') }}</div>
                        @endif

                        <p class="mb-1">Selamat datang, <strong>{{ Auth::user()?->name ?? 'Pengguna' }}</strong>!</p>
                        <p class="text-muted small mb-4">
                            Email terdaftar: {{ Auth::user()?->email ?? '-' }}
                            @if(Auth::user()?->role)
                                &middot; Role: <span class="text-uppercase fw-semibold">{{ Auth::user()->role }}</span>
                            @endif
                        </p>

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
                                        @if(Route::has('armada.index'))
                                            <a href="{{ route('armada.index') }}" class="btn btn-primary btn-sm w-100">Buka Modul</a>
                                        @else
                                            <button type="button" class="btn btn-secondary btn-sm w-100" disabled>Rute Belum Tersedia</button>
                                        @endif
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
                                        @if(Route::has('paket.index'))
                                            <a href="{{ route('paket.index') }}" class="btn btn-primary btn-sm w-100">Buka Modul</a>
                                        @else
                                            <button type="button" class="btn btn-secondary btn-sm w-100" disabled>Segera Hadir</button>
                                        @endif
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
                                        @if(Route::has('driver.index'))
                                            <a href="{{ route('driver.index') }}" class="btn btn-primary btn-sm w-100">Buka Modul</a>
                                        @else
                                            <button type="button" class="btn btn-secondary btn-sm w-100" disabled>Rute Belum Tersedia</button>
                                        @endif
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