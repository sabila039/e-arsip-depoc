<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arsip extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'tgl_sikd' => 'date',
        'diverifikasi_at' => 'datetime',
    ];

    public function klasifikasi()
    {
        return $this->belongsTo(Klasifikasi::class, 'klasifikasi_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(LokasiPenyimpanan::class, 'lokasi_id');
    }

    public function files()
    {
        return $this->hasMany(ArsipFile::class);
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}