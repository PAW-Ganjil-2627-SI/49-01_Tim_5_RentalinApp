<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    // Menampilkan halaman utama & fitur pencarian
    public function index(Request $request)
    {
        $search = $request->input('search');

        $drivers = Driver::when($search, function ($query, $search) {
            return $query->where('nama_driver', 'like', "%{$search}%")
                         ->orWhere('nomor_sim', 'like', "%{$search}%");
        })->orderBy('id', 'desc')->get();

        return view('driver.index', compact('drivers', 'search'));
    }

    // Menyimpan data driver baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_driver' => 'required|string|max:255',
            'nomor_sim' => 'required|string|max:100',
            'kontak' => 'required|string|max:50',
            'status_keaktifan' => 'required|in:Aktif,Tidak Aktif',
        ]);

        Driver::create($request->all());

        return redirect()->route('driver.index')->with('success', 'Data driver berhasil ditambahkan!');
    }

    // Menampilkan halaman form edit
    public function edit($id)
    {
        $driver = Driver::findOrFail($id);
        return view('driver.edit', compact('driver'));
    }

    // Memperbarui data driver
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_driver' => 'required|string|max:255',
            'nomor_sim' => 'required|string|max:100',
            'kontak' => 'required|string|max:50',
            'status_keaktifan' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $driver = Driver::findOrFail($id);
        $driver->update($request->all());

        return redirect()->route('driver.index')->with('success', 'Data driver berhasil diperbarui!');
    }

    // Menghapus data driver
    public function destroy($id)
    {
        $driver = Driver::findOrFail($id);
        $driver->delete();

        return redirect()->route('driver.index')->with('success', 'Data driver berhasil dihapus!');
    }
}