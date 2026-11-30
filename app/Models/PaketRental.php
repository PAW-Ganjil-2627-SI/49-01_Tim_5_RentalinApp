<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketRental extends Model
{
    // Pilihan jenis paket dan fasilitas (dipakai di validasi dan tampilan)
    public const JENIS     = ['Lepas Kunci', 'All-in', 'Luar Kota'];
    public const FASILITAS = ['Sopir', 'BBM', 'Tol & Parkir', 'Asuransi'];

    // Kolom yang boleh diisi lewat PaketRental::create() dan $paket->update()
    protected $fillable = [
        'nama_paket',
        'jenis_paket',
        'durasi',
        'harga',
        'fasilitas',
        'ketentuan',
    ];

    // Ubah tipe data otomatis saat dibaca/disimpan
    protected $casts = [
        'durasi'    => 'integer',
        'harga'     => 'integer',
        'fasilitas' => 'array',   // JSON di database <-> array di PHP
    ];
}
