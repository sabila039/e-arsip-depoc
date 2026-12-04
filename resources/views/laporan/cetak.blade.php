<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Arsip - SIMONIN</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h3 { margin: 0; font-size: 18px; }
        .header h4 { margin: 5px 0; font-size: 16px; }
        .header p { margin: 0; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #f2f2f2; }
        .footer { margin-top: 30px; text-align: right; font-size: 12px; }
        
        /* Pengaturan saat diprint */
        @media print {
            @page { size: landscape; margin: 15px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <!-- Kop Surat -->
    <div class="header">
        <h3>DINAS PERPUSTAKAAN DAN KEARSIPAN</h3>
        <h4>KOTA CIREBON</h4>
        <p>Laporan Data Arsip Digital | Dicetak: {{ date('d F Y') }}</p>
    </div>

    <!-- Tabel Data -->
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nomor Arsip</th>
                <th>Judul Arsip</th>
                <th>Klasifikasi</th>
                <th>Lokasi Penyimpanan</th>
                <th>Tanggal Input</th>
            </tr>
        </thead>
        <tbody>
            @forelse($arsips as $index => $a)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $a->nomor_arsip }}</td>
                <td>{{ $a->judul_arsip }}</td>
                <td>{{ $a->klasifikasi->nama_klasifikasi ?? '-' }}</td>
                <td>{{ $a->lokasi->nama_lokasi ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($a->created_at)->format('d-m-Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">Tidak ada data.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Cirebon, {{ date('d F Y') }}<br><br><br><br>
        <b>Kepala Dinas Perpustakaan dan Kearsipan</b></p>
    </div>

</body>
</html>