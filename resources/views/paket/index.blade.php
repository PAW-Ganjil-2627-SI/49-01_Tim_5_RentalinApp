<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Data Paket Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="text-center fw-semibold mb-4">Manajemen Data Paket Rental</h2>

    {{-- Pesan sukses dari controller --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- ================= FORM TAMBAH (CREATE) ================= --}}
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Tambah Paket</div>
                <div class="card-body">
                    <form action="{{ route('paket.store') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="nama_paket" class="form-label">Nama Paket</label>
                            <input type="text" id="nama_paket" name="nama_paket"
                                   class="form-control @error('nama_paket') is-invalid @enderror"
                                   value="{{ old('nama_paket') }}">
                            @error('nama_paket') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jenis_paket" class="form-label">Jenis Paket</label>
                            <select id="jenis_paket" name="jenis_paket"
                                    class="form-select @error('jenis_paket') is-invalid @enderror">
                                <option value="">-- Pilih --</option>
                                @foreach (\App\Models\PaketRental::JENIS as $jenis)
                                    <option value="{{ $jenis }}" {{ old('jenis_paket') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                                @endforeach
                            </select>
                            @error('jenis_paket') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="durasi" class="form-label">Durasi Sewa (hari)</label>
                            <input type="number" id="durasi" name="durasi" min="1" max="30"
                                   class="form-control @error('durasi') is-invalid @enderror"
                                   value="{{ old('durasi') }}">
                            @error('durasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga (Rp)</label>
                            <input type="number" id="harga" name="harga" min="100000"
                                   class="form-control @error('harga') is-invalid @enderror"
                                   value="{{ old('harga') }}">
                            @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Fasilitas</label>
                            @foreach (\App\Models\PaketRental::FASILITAS as $i => $f)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]"
                                           id="fasilitas_{{ $i }}" value="{{ $f }}"
                                           {{ in_array($f, old('fasilitas', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="fasilitas_{{ $i }}">{{ $f }}</label>
                                </div>
                            @endforeach
                            @error('fasilitas') <div class="text-danger small">{{ $message }}</div> @enderror
                            @error('fasilitas.*') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="ketentuan" class="form-label">Ketentuan</label>
                            <textarea id="ketentuan" name="ketentuan" rows="3"
                                      class="form-control @error('ketentuan') is-invalid @enderror">{{ old('ketentuan') }}</textarea>
                            @error('ketentuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Simpan Data</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- ================= TABEL DAFTAR (READ) ================= --}}
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">Daftar Paket Rental</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-secondary">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Paket</th>
                                    <th>Jenis</th>
                                    <th>Durasi</th>
                                    <th>Harga</th>
                                    <th>Fasilitas</th>
                                    <th>Ketentuan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($daftarPaket as $paket)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $paket->nama_paket }}</td>
                                        <td>{{ $paket->jenis_paket }}</td>
                                        <td>{{ $paket->durasi }} hari</td>
                                        <td>Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                                        <td>{{ empty($paket->fasilitas) ? '-' : implode(', ', $paket->fasilitas) }}</td>
                                        <td>{{ $paket->ketentuan }}</td>
                                        <td class="text-nowrap">
                                            {{-- UPDATE --}}
                                            <a href="{{ route('paket.edit', $paket) }}" class="btn btn-warning btn-sm">Edit</a>

                                            {{-- DELETE --}}
                                            <form action="{{ route('paket.destroy', $paket) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
