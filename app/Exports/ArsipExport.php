<?php

namespace App\Exports;

use App\Models\Arsip;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ArsipExport implements FromArray, WithEvents, ShouldAutoSize
{
    public function array(): array
    {
        $arsips = Arsip::with(['klasifikasi', 'lokasi'])->latest()->get();
        
        $data = [];
        
        // BARIS 1 & 2: HEADER BERTINGKAT (Sesuai Gambar)
        $data[] = [
            'No', 'Jenis / Seri Arsip', 'Tingkat Perkembangan', 'Kurun Waktu', 'Jumlah', 
            'Ket. Indeks Lokasi', 'Ket. Lokasi Simpan', '', '', 'Jadwal Retensi Arsip', '', ''
        ];
        $data[] = [
            '', '', '', '', '', '', 'Sampul Box', "Rak/Roll\nO'Pack", 'Ruang/Depo', 'Aktif', 'InAktif', 'Keterangan'
        ];

        // BARIS DATA
        $no = 1;
        foreach ($arsips as $a) {
            $data[] = [
                $no++,
                $a->judul_arsip,
                'asli', // Placeholder karena tidak ada di DB
                '-', // Placeholder
                '1 berkas', // Placeholder
                $a->klasifikasi->name ?? 'Sejarah',
                '-', // Sampul Box
                '01', // Rak/Roll
                $a->lokasi->name ?? 'Depo C',
                '-', // Aktif
                '-', // InAktif
                'Permanen' // Keterangan
            ];
        }

        return $data;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // 1. Tambahkan Judul di Paling Atas (Geser baris ke bawah)
                $sheet->insertNewRowBefore(1, 1);
                $sheet->setCellValue('A1', 'Nama Pencipta Arsip : Lembaga Kearsipan Daerah');
                $sheet->mergeCells('A1:L1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);

                // 2. Merge Cell untuk Header
                $sheet->mergeCells('A2:A3'); // No
                $sheet->mergeCells('B2:B3'); // Jenis / Seri Arsip
                $sheet->mergeCells('C2:C3'); // Tingkat Perkembangan
                $sheet->mergeCells('D2:D3'); // Kurun Waktu
                $sheet->mergeCells('E2:E3'); // Jumlah
                $sheet->mergeCells('F2:F3'); // Ket. Indeks Lokasi
                $sheet->mergeCells('G2:I2'); // Ket. Lokasi Simpan (Gabungan 3 kolom)
                $sheet->mergeCells('J2:L2'); // Jadwal Retensi Arsip (Gabungan 3 kolom)

                // 3. Styling Header (Warna Biru Gelap seperti gambar)
                $sheet->getStyle('A2:L3')->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FF1E3A8A'], // Warna Biru Gelap
                    ],
                    'font' => [
                        'color' => ['argb' => 'FFFFFFFF'], // Teks Putih
                        'bold' => true,
                        'size' => 10
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true
                    ],
                ]);

                // 4. Border untuk Seluruh Tabel
                $highestRow = $sheet->getHighestRow();
                $sheet->getStyle('A2:L' . $highestRow)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['argb' => 'FF000000'],
                        ],
                    ],
                ]);

                // 5. Text Wrap untuk Kolom Judul (Kolom B)
                $sheet->getStyle('B4:B' . $highestRow)->getAlignment()->setWrapText(true);
                
                // 6. Atur Tinggi Baris
                $sheet->getRowDimension(1)->setRowHeight(25); // Baris Judul
                $sheet->getRowDimension(2)->setRowHeight(30); // Header 1
                $sheet->getRowDimension(3)->setRowHeight(30); // Header 2
                
                for ($row = 4; $row <= $highestRow; $row++) {
                    $sheet->getRowDimension($row)->setRowHeight(40); // Baris Data
                }
            },
        ];
    }
}