<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LokasiPenyimpanan extends Model
{
    use HasFactory;

    // TAMBAHKAN BARIS INI UNTUK MEMBERITAHU NAMA TABEL YANG BENAR
    protected $table = 'lokasi_penyimpanan';

    protected $guarded = [];

    public function klasifikasi()
    {
        return $this->belongsTo(Klasifikasi::class, 'klasifikasi_id');
    }
}