<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

@php
    // Fasilitas yang dicentang: pakai input terakhir jika validasi gagal, kalau tidak pakai data lama
    $fasilitasTerpilih = old('_token') ? old('fasilitas', []) : ($paket->fasilitas ?? []);
@endphp

<div class="container py-5">
    <h2 class="text-center fw-semibold mb-4">Manajemen Data Paket Rental</h2>

    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-warning">Edit Paket</div>
                <div class="card-body">
                    {{-- UPDATE: form dengan method PUT --}}
                    <form action="{{ route('paket.update', $paket) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_paket" class="form-label">Nama Paket</label>
                            <input type="text" id="nama_paket" name="nama_paket"
                                   class="form-control @error('nama_paket') is-invalid @enderror"
                                   value="{{ old('nama_paket', $paket->nama_paket) }}">
                            @error('nama_paket') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jenis_paket" class="form-label">Jenis Paket</label>
                            <select id="jenis_paket" name="jenis_paket"
                                    class="form-select @error('jenis_paket') is-invalid @enderror">
                                @foreach (\App\Models\PaketRental::JENIS as $jenis)
                                    <option value="{{ $jenis }}" {{ old('jenis_paket', $paket->jenis_paket) == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                                @endforeach
                            </select>
                            @error('jenis_paket') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="durasi" class="form-label">Durasi Sewa (hari)</label>
                            <input type="number" id="durasi" name="durasi" min="1" max="30"
                                   class="form-control @error('durasi') is-invalid @enderror"
                                   value="{{ old('durasi', $paket->durasi) }}">
                            @error('durasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga (Rp)</label>
                            <input type="number" id="harga" name="harga" min="100000"
                                   class="form-control @error('harga') is-invalid @enderror"
                                   value="{{ old('harga', $paket->harga) }}">
                            @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Fasilitas</label>
                            @foreach (\App\Models\PaketRental::FASILITAS as $i => $f)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]"
                                           id="fasilitas_{{ $i }}" value="{{ $f }}"
                                           {{ in_array($f, $fasilitasTerpilih) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="fasilitas_{{ $i }}">{{ $f }}</label>
                                </div>
                            @endforeach
                            @error('fasilitas') <div class="text-danger small">{{ $message }}</div> @enderror
                            @error('fasilitas.*') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="ketentuan" class="form-label">Ketentuan</label>
                            <textarea id="ketentuan" name="ketentuan" rows="3"
                                      class="form-control @error('ketentuan') is-invalid @enderror">{{ old('ketentuan', $paket->ketentuan) }}</textarea>
                            @error('ketentuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('paket.index') }}" class="btn btn-secondary w-50">Batal</a>
                            <button type="submit" class="btn btn-warning w-50">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
