<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatAnalisis extends Model
{
    protected $table = 'riwayat_analisis';

    protected $fillable = [
        'jenis_motor',
        'km_awal',
        'km_akhir',
        'km_terpakai',
        'hasil_analisis',
    ];

    protected $casts = [
        'hasil_analisis' => 'array', // otomatis encode/decode JSON <-> array PHP
    ];
}
