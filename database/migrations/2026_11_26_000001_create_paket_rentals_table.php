<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel paket_rentals
     * (struktur sama dengan tabel paket_rental di Modul 2)
     */
    public function up(): void
    {
        Schema::create('paket_rentals', function (Blueprint $table) {
            $table->id();                                              // primary key, auto increment
            $table->string('nama_paket', 100)->unique();               // nama paket, tidak boleh kembar
            $table->enum('jenis_paket', ['Lepas Kunci', 'All-in', 'Luar Kota']);
            $table->unsignedTinyInteger('durasi');                     // dalam hari (1-30)
            $table->unsignedInteger('harga');                          // dalam rupiah
            $table->json('fasilitas')->nullable();                     // daftar fasilitas, contoh ["Sopir","BBM"]
            $table->text('ketentuan');
            $table->timestamps();                                      // created_at & updated_at
        });
    }

    /**
     * Dijalankan saat rollback: hapus tabel
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_rentals');
    }
};
