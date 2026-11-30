<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Data Driver / Pengemudi</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f4f6f9;
            color: #333;
            padding: 30px 20px;
        }
        .page-title {
            text-align: center;
            font-size: 26px;
            font-weight: 600;
            color: #212529;
            margin-bottom: 30px;
        }
        .alert-success {
            max-width: 1200px;
            margin: 0 auto 20px auto;
            background-color: #d1e7dd;
            color: #0f5132;
            padding: 12px 20px;
            border-radius: 6px;
            border: 1px solid #badbcc;
            font-size: 14px;
        }
        .main-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 850px) {
            .main-wrapper {
                grid-template-columns: 1fr;
            }
        }
        .card {
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            border: 1px solid #dee2e6;
            overflow: hidden;
        }
        .card-header {
            padding: 14px 20px;
            color: #ffffff;
            font-weight: 500;
            font-size: 16px;
        }
        .header-blue {
            background-color: #0d6efd;
        }
        .header-dark {
            background-color: #212529;
        }
        .card-body {
            padding: 20px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            color: #495057;
        }
        input[type="text"], select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 14px;
            color: #212529;
            background-color: #fff;
        }
        input[type="text"]:focus, select:focus {
            outline: none;
            border-color: #0d6efd;
        }
        .btn-submit {
            width: 100%;
            background-color: #0d6efd;
            color: #ffffff;
            padding: 10px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            margin-top: 6px;
        }
        .btn-submit:hover {
            background-color: #0b5ed7;
        }
        .search-form {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
        }
        .search-form input[type="text"] {
            flex: 1;
        }
        .btn-search {
            background-color: #212529;
            color: #fff;
            border: none;
            padding: 9px 16px;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
        }
        .btn-reset {
            background-color: #6c757d;
            color: #fff;
            text-decoration: none;
            padding: 9px 14px;
            border-radius: 4px;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
        }
        .table-responsive {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        thead tr {
            background-color: #e9ecef;
            color: #212529;
        }
        th, td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        th {
            font-weight: 600;
        }
        tbody tr:hover {
            background-color: #f8f9fa;
        }
        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }
        .badge-aktif {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        .badge-nonaktif {
            background-color: #f8d7da;
            color: #842029;
        }
        .btn-action {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            margin-right: 4px;
        }
        .btn-edit {
            background-color: #ffc107;
            color: #212529;
        }
        .btn-delete {
            background-color: #dc3545;
            color: #fff;
        }
    </style>
</head>
<body>

    <h1 class="page-title">Manajemen Data Driver / Pengemudi</h1>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="main-wrapper">
        <!-- Kartu Kiri: Form Tambah Driver -->
        <div class="card">
            <div class="card-header header-blue">
                Tambah Driver
            </div>
            <div class="card-body">
                <form action="{{ route('driver.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="nama_driver">Nama Lengkap Driver</label>
                        <input type="text" id="nama_driver" name="nama_driver" placeholder="Masukkan nama driver" required>
                    </div>
                    <div class="form-group">
                        <label for="nomor_sim">Nomor SIM</label>
                        <input type="text" id="nomor_sim" name="nomor_sim" placeholder="Masukkan nomor SIM aktif" required>
                    </div>
                    <div class="form-group">
                        <label for="kontak">Kontak / No. HP</label>
                        <input type="text" id="kontak" name="kontak" placeholder="Contoh: 08123456789" required>
                    </div>
                    <div class="form-group">
                        <label for="status_keaktifan">Status Keaktifan</label>
                        <select id="status_keaktifan" name="status_keaktifan" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-submit">Simpan Data</button>
                </form>
            </div>
        </div>

        <!-- Kartu Kanan: Daftar Driver -->
        <div class="card">
            <div class="card-header header-dark">
                Daftar Driver / Pengemudi
            </div>
            <div class="card-body">
                <!-- Form Pencarian -->
                <form action="{{ route('driver.index') }}" method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Cari nama driver atau nomor SIM..." value="{{ $search ?? '' }}">
                    <button type="submit" class="btn-search">Cari</button>
                    @if (!empty($search))
                        <a href="{{ route('driver.index') }}" class="btn-reset">Reset</a>
                    @endif
                </form>

                <!-- Tabel Data -->
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Driver</th>
                                <th>Nomor SIM</th>
                                <th>Kontak</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($drivers as $i => $driver)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $driver->nama_driver }}</td>
                                    <td>{{ $driver->nomor_sim }}</td>
                                    <td>{{ $driver->kontak }}</td>
                                    <td>
                                        @if ($driver->status_keaktifan === 'Aktif')
                                            <span class="badge badge-aktif">Aktif</span>
                                        @else
                                            <span class="badge badge-nonaktif">Tidak Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('driver.edit', $driver->id) }}" class="btn-action btn-edit">Edit</a>
                                        <form action="{{ route('driver.destroy', $driver->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data driver ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #6c757d; padding: 20px;">
                                        Belum ada data driver yang tersimpan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>