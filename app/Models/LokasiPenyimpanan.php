<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LokasiPenyimpanan extends Model
{
    use HasFactory;

    // INI KUNCI UTAMANYA: MEMAKSA LARAVEL MEMBACA TABEL TANPA HURUF 'S'
    protected $table = 'lokasi_penyimpanan';

    protected $guarded = [];

    public function klasifikasi()
    {
        return $this->belongsTo(Klasifikasi::class, 'klasifikasi_id');
    }
}