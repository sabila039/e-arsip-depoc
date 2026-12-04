<?php

namespace App\Imports;

use App\Models\Arsip;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ArsipImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Arsip([
            'nomor_arsip'    => $row['nomor_arsip'],
            'judul_arsip'    => $row['judul_arsip'],
            'klasifikasi_id' => $row['klasifikasi_id'], // Sesuaikan dengan header di Excel
            'lokasi_id'      => $row['lokasi_id'],      // Sesuaikan dengan header di Excel
        ]);
    }
}