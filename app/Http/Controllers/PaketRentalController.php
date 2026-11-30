<?php

namespace App\Http\Controllers;

use App\Models\PaketRental;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaketRentalController extends Controller
{
    /**
     * READ - Menampilkan form tambah (kiri) dan daftar paket (kanan)
     */
    public function index()
    {
        // Ambil semua paket, terbaru di atas
        $daftarPaket = PaketRental::latest()->get();

        return view('paket.index', compact('daftarPaket'));
    }

    /**
     * CREATE (1) - Form tambah sudah ada di halaman index
     */
    public function create()
    {
        return redirect()->route('paket.index');
    }

    /**
     * CREATE (2) - Menyimpan paket baru ke database
     */
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        PaketRental::create($data);

        return redirect()->route('paket.index')
            ->with('success', 'Paket rental berhasil disimpan!');
    }

    /**
     * UPDATE (1) - Menampilkan form edit berisi data lama
     */
    public function edit(PaketRental $paket)
    {
        return view('paket.edit', compact('paket'));
    }

    /**
     * UPDATE (2) - Menyimpan perubahan paket
     */
    public function update(Request $request, PaketRental $paket)
    {
        $data = $this->validasi($request, $paket);

        $paket->update($data);

        return redirect()->route('paket.index')
            ->with('success', 'Paket rental berhasil diubah!');
    }

    /**
     * DELETE - Menghapus paket
     */
    public function destroy(PaketRental $paket)
    {
        $paket->delete();

        return redirect()->route('paket.index')
            ->with('success', 'Paket rental berhasil dihapus.');
    }

    /**
     * Validasi input form (dipakai oleh store dan update).
     * Aturannya sama dengan validasi PHP native di Modul 1 & 2.
     */
    private function validasi(Request $request, ?PaketRental $paket = null): array
    {
        $data = $request->validate([
            'nama_paket'  => [
                'required', 'string', 'min:3', 'max:100',
                // nama tidak boleh kembar; saat edit, paket itu sendiri dikecualikan
                Rule::unique('paket_rentals', 'nama_paket')->ignore($paket?->id),
            ],
            'jenis_paket' => ['required', Rule::in(PaketRental::JENIS)],
            'durasi'      => ['required', 'integer', 'between:1,30'],
            'harga'       => ['required', 'integer', 'min:100000', 'max:4000000000'],
            'fasilitas'   => ['nullable', 'array'],
            'fasilitas.*' => [Rule::in(PaketRental::FASILITAS)],
            'ketentuan'   => ['required', 'string', 'min:10'],
        ], [
            'nama_paket.required'  => 'Nama paket wajib diisi',
            'nama_paket.min'       => 'Nama paket minimal 3 karakter',
            'nama_paket.max'       => 'Nama paket maksimal 100 karakter',
            'nama_paket.unique'    => 'Nama paket sudah terdaftar',
            'jenis_paket.required' => 'Pilih jenis paket',
            'jenis_paket.in'       => 'Jenis paket tidak valid',
            'durasi.required'      => 'Durasi sewa wajib diisi',
            'durasi.integer'       => 'Durasi hanya boleh angka',
            'durasi.between'       => 'Durasi sewa antara 1-30 hari',
            'harga.required'       => 'Harga paket wajib diisi',
            'harga.integer'        => 'Harga hanya boleh angka (tanpa titik)',
            'harga.min'            => 'Harga minimal Rp 100.000',
            'harga.max'            => 'Harga terlalu besar',
            'fasilitas.*.in'       => 'Fasilitas tidak valid',
            'ketentuan.required'   => 'Ketentuan wajib diisi',
            'ketentuan.min'        => 'Ketentuan minimal 10 karakter',
        ]);

        // Jika tidak ada checkbox yang dicentang, simpan sebagai array kosong
        $data['fasilitas'] = $data['fasilitas'] ?? [];

        // Aturan khusus: paket All-in wajib termasuk Sopir dan BBM
        if ($data['jenis_paket'] === 'All-in'
            && (!in_array('Sopir', $data['fasilitas']) || !in_array('BBM', $data['fasilitas']))) {
            throw ValidationException::withMessages([
                'fasilitas' => 'Paket All-in wajib termasuk Sopir dan BBM',
            ]);
        }

        return $data;
    }
}
