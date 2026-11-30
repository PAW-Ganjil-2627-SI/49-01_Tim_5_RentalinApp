<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $table = 'drivers';

    protected $fillable = [
        'nama_driver',
        'nomor_sim',
        'kontak',
        'status_keaktifan',
    ];
}